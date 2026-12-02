<?php

namespace XoopsModules\Logcounterx;

use Xmf\Request;
use XoopsModules\Tadtools\Utility;

/**
 * 計數：每頁觸發的 hit()（計數觸發區塊）與計數器區塊資料。
 * hit() 在網站每一頁執行，SQL 與 3.0 版 blocks/count_up.php 逐句對應，修改前先跑等價比對。
 */
class Counter
{
    // 總計存在 logcounterx_count 的這一列
    public const TOTAL_YMD = '1111-11-11';

    public static function hit(): string
    {
        try {
            self::count();
        } catch (\Throwable $e) {
            // ponytail: 計數失敗不可中斷頁面，只記錄錯誤
            trigger_error('logcounterx: ' . $e->getMessage(), E_USER_WARNING);
        }
        return '';
    }

    private static function count(): void
    {
        global $xoopsDB, $xoopsUser;

        Log::recordAttack();

        // 切換佈景後清掉計數器區塊快取（區塊圖檔可能依佈景而異）
        if (Request::hasVar('xoops_theme_select', 'POST')) {
            Tools::clearBlockCache();
        }

        // 站內換頁不計
        if (isset($_SERVER['HTTP_REFERER']) && preg_match('/^' . preg_quote(XOOPS_URL, '/') . '/', $_SERVER['HTTP_REFERER'])) {
            return;
        }

        // 清掉無效 UTF-8 位元組（如 %FF 解碼後），嚴格模式下 INSERT 才不會失敗
        $HttpReferer = isset($_SERVER['HTTP_REFERER']) ? mb_scrub(urldecode($_SERVER['HTTP_REFERER']), 'UTF-8') : '';
        $RemoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';
        $RemoteHost = $_SERVER['REMOTE_HOST'] ?? '';
        if ('' == $RemoteHost) {
            $RemoteHost = $RemoteAddr;
        }
        $slashedRH = $xoopsDB->escape($RemoteHost);
        $PathInfo = mb_scrub($_SERVER['REQUEST_URI'] ?? '', 'UTF-8');
        $UserAgent = mb_scrub($_SERVER['HTTP_USER_AGENT'] ?? '', 'UTF-8');

        $CONF = Config::all();
        $NowTime = time() + (int) ($CONF['TIME_OFFSET'] ?? 0) * 60 * 60;
        $NowYMD = date('Y-m-d', $NowTime);
        $NowHMS = date('H:i:s', $NowTime);
        $NowHour = date('H', $NowTime);
        $NowWDay = date('w', $NowTime);
        $NowDate = date('Y/m/d', $NowTime);
        $CountUp = 1;

        $ipTable = Tools::table('ip');
        $countTable = Tools::table('count');
        $logTable = Tools::table('log');

        // 清掉超過間隔的造訪紀錄
        self::exec('DELETE FROM ' . $ipTable . ' WHERE acctime < ' . ($NowTime - (int) ($CONF['IP_INTERVAL'] ?? 0)));

        // 間隔內再次造訪：不計數，只更新時間；登入會員補記帳號
        $sql = 'SELECT accip FROM ' . $ipTable . " WHERE accip = '$slashedRH'";
        if (0 != $xoopsDB->getRowsNum(self::select($sql))) {
            if ('' == $HttpReferer && is_object($xoopsUser)) {
                $sql = 'SELECT recid, uname FROM ' . $logTable
                    . " WHERE remote_host = '$slashedRH' ORDER BY accday DESC, acctime DESC LIMIT 1";
                $row = $xoopsDB->fetchRow(self::select($sql));
                // 3.0 版查無記錄時仍送出 "WHERE recid = "（語法錯誤），此處略過
                if ($row && '' == $row[1]) {
                    $UserName = $xoopsDB->escape(mb_substr($xoopsUser->uname(), 0, 25));
                    self::exec('UPDATE ' . $logTable . " SET uname='$UserName' WHERE recid = " . (int) $row[0]);
                }
            }
            self::exec('UPDATE ' . $ipTable . " SET acctime = $NowTime WHERE accip = '$slashedRH'");
            return;
        }

        if (!empty($CONF['NO_HOST_COUNT']) && isset($CONF['IGNORE_HOST']) && Config::hostIgnored($RemoteHost)) {
            $CountUp = 0;
        }

        if (preg_match('/Robot/i', Parser::browser($UserAgent))) {
            $RobotCount = 1;
            if (0 != $CountUp && !empty($CONF['NO_ROBOT_COUNT'])) {
                $CountUp = 0;
            }
        } else {
            $RobotCount = 0;
        }

        // IGNORE：同一 IP 兩個請求同時首次造訪時，第二個不因主鍵重複中止整個計數
        self::exec('INSERT IGNORE INTO ' . $ipTable . " (accip, acctime) VALUES ('$slashedRH', $NowTime)");

        if (0 != $CountUp) {
            // ponytail: 不在每次計數清區塊快取（每頁多一次查詢加快取目錄掃描）；區塊設了快取時間就依該時間更新，後台存檔時才清
            self::exec('UPDATE ' . $countTable . " SET cnt = (cnt + $CountUp), robot = (robot + $RobotCount) WHERE ymd = '" . self::TOTAL_YMD . "'");
            // 單句完成：當日第一筆兩個請求同時進來時，先查後 INSERT 會撞主鍵而中止後續計數與記錄
            self::exec('INSERT INTO ' . $countTable . " (ymd, cnt, robot) VALUES ('$NowDate', $CountUp, $RobotCount)"
                . " ON DUPLICATE KEY UPDATE cnt = (cnt + $CountUp), robot = (robot + $RobotCount)");
            self::exec('UPDATE ' . Tools::table('hours') . " SET cnt = (cnt + $CountUp), robot = (robot + $RobotCount) WHERE hour = '$NowHour'");
        }
        $total = self::total();

        // 記錄：remote_host 只在啟用反查主機名稱時寫入
        if ($RemoteAddr == $RemoteHost && !empty($CONF['USE_GET_HOST'])) {
            $RemoteHost = gethostbyaddr($RemoteAddr);
            $slashedRH = $xoopsDB->escape(mb_substr((string) $RemoteHost, 0, 150));
        } else {
            $slashedRH = '';
        }
        if ('' != trim($HttpReferer) && !preg_match('/^(http:\/\/|https:\/\/|ftp:\/\/)/', trim($HttpReferer))) {
            $HttpReferer = '!' . trim($HttpReferer) . '!';
        }
        $UserName = is_object($xoopsUser) ? $xoopsUser->getVar('uname') : '';
        // 依欄位長度截斷，嚴格模式下超長字串不會讓 INSERT 失敗（非嚴格模式 MySQL 本來就會截斷）
        $sql = 'INSERT INTO ' . $logTable
            . ' (remote_host, user_agent, path_info, referer, acccnt, uname, accday, acctime, accwday)'
            . '  VALUES '
            . " ('$slashedRH', '" . $xoopsDB->escape(mb_substr($UserAgent, 0, 150)) . "', '" . $xoopsDB->escape(mb_substr($PathInfo, 0, 80)) . "',"
            . " '" . $xoopsDB->escape(mb_substr($HttpReferer, 0, 254)) . "', $total, '" . $xoopsDB->escape(mb_substr($UserName, 0, 25)) . "', '$NowYMD', '$NowHMS', '$NowWDay')";
        self::exec($sql);

        // 記錄量超過上限 1.1 倍時，依累計數刪掉舊記錄
        $row = $xoopsDB->fetchRow(self::select('SELECT MAX(acccnt), COUNT(recid) FROM ' . $logTable));
        [$Max, $CNT] = $row ?: [0, 0];
        // LOG_LIMIT <= 0 視為不限制（同 Log::trim()）
        $limit = (int) ($CONF['LOG_LIMIT'] ?? 0);
        if ($limit > 0 && $CNT > $limit * 1.1) {
            self::exec('DELETE FROM ' . $logTable . ' WHERE acccnt < ' . ((int) $Max - $limit));
        }
    }

    public static function total(): int
    {
        global $xoopsDB;
        $row = $xoopsDB->fetchRow(self::select('SELECT cnt FROM ' . Tools::table('count') . " WHERE ymd = '" . self::TOTAL_YMD . "'"));
        return $row ? (int) $row[0] : 0;
    }

    // 後台重設總計
    public static function setTotal(int $cnt): void
    {
        global $xoopsDB;
        $table = Tools::table('count');
        $res = self::select('SELECT cnt FROM ' . $table . " WHERE ymd = '" . self::TOTAL_YMD . "'");
        if (0 == $xoopsDB->getRowsNum($res)) {
            self::exec('INSERT INTO ' . $table . " (ymd, cnt) VALUES ('" . self::TOTAL_YMD . "', $cnt)");
        } else {
            self::exec('UPDATE ' . $table . " SET cnt = $cnt WHERE ymd = '" . self::TOTAL_YMD . "'");
        }
    }

    // 改時差後：清空 IP 間隔表（時間基準已變）、歸零小時統計
    public static function resetForTimeOffset(bool $offsetChanged): void
    {
        if ($offsetChanged) {
            self::exec('DELETE FROM ' . Tools::table('ip'));
        }
        self::exec('UPDATE ' . Tools::table('hours') . ' SET cnt = 0, robot = 0');
    }

    // 計數器區塊資料
    public static function blockData(): array
    {
        global $xoopsConfig;
        $CONF = Config::all();
        $block = [
            'use_char' => $CONF['USE_IMGORCHR'] ?? 0,
            'style'    => htmlspecialchars($CONF['USE_CHR_STYLE'] ?? ''),
        ];

        $nowtime = time() + (int) ($CONF['TIME_OFFSET'] ?? 0) * 60 * 60;
        $table = Tools::table('count');
        $items = [];
        if (!empty($CONF['SHOW_DAY'])) {
            $items[] = ['day', _LCX_BLK_DAY, "SELECT cnt FROM $table WHERE ymd = '" . date('Y-m-d', $nowtime) . "'"];
        }
        if (!empty($CONF['SHOW_YESTERDAY'])) {
            $items[] = ['yesterday', _LCX_BLK_YESTERDAY, "SELECT cnt FROM $table WHERE ymd = '" . date('Y-m-d', $nowtime - 86400) . "'"];
        }
        if (!empty($CONF['SHOW_WEEK'])) {
            $items[] = ['week', _LCX_BLK_WEEK, "SELECT sum(cnt) as CNT FROM $table WHERE ymd >= '" . date('Y-m-d', $nowtime - 86400 * (int) date('w', $nowtime)) . "'"];
        }
        if (!empty($CONF['SHOW_MONTH'])) {
            $items[] = ['month', _LCX_BLK_MONTH, "SELECT sum(cnt) as CNT FROM $table WHERE (ymd like '" . date('Y-m-%', $nowtime) . "') OR (ymd like '" . date('Y/m/%', $nowtime) . "')"];
        }
        $items[] = ['total', _LCX_BLK_TOTAL, "SELECT cnt FROM $table WHERE (ymd = '1111-11-11') OR (ymd = '1111/11/11')"];

        global $xoopsDB;
        $cleanLabel = static fn (string $t): string => trim((string) (preg_replace('/[\s:：]+$/u', '', $t) ?? $t));
        $block['counts'] = [];
        foreach ($items as [$key, $title, $sql]) {
            $row = $xoopsDB->fetchRow(self::select($sql));
            $cnt = $row ? $row[0] : null;
            $block['counts'][] = [
                'key'             => $key,
                'count'           => $cnt,
                'formatted_count' => null !== $cnt ? number_format((int) $cnt) : '',
                'title'           => $title,
                'label'           => $cleanLabel($title),
                'digits'          => self::digits($cnt),
            ];
        }

        if (!empty($CONF['SHOW_AVE'])) {
            $row = $xoopsDB->fetchRow(self::select("SELECT count(ymd) AS DAYS, sum(cnt) as CNT FROM $table WHERE ymd > '1111-11-11'"));
            [$days, $cnt] = $row ?: [0, 0];
            if (0 != $days && 0 != $cnt) {
                $cnt = ceil($cnt / $days);
                $block['counts'][] = [
                    'key'             => 'ave',
                    'count'           => $cnt,
                    'formatted_count' => number_format((int) $cnt),
                    'title'           => _LCX_BLK_AVE,
                    'label'           => $cleanLabel(_LCX_BLK_AVE),
                    'digits'          => self::digits($cnt),
                ];
            }
        }

        // 數字圖檔目錄：佈景同名目錄優先，其次為後台選定的 IMG_DIR
        $base = XOOPS_ROOT_PATH . '/modules/logcounterx/images/';
        $imgDir = $CONF['IMG_DIR'] ?? '';
        $imagedir = '';
        if ('' != $imgDir && Config::validImageDir($imgDir)) {
            $imagedir = $imgDir . '/';
        }
        $theme = (string) ($xoopsConfig['theme_set'] ?? '');
        if ('' !== $theme && Config::validImageDir($theme)) {
            $imagedir = $theme . '/';
        }
        $block['imagedir'] = $imagedir;

        // 0～9 圖檔尺寸一致時才輸出 width / height
        $imageattr = '';
        $size = @getimagesize($base . $imagedir . '0.gif');
        if ($size) {
            [$width, $height] = $size;
            for ($i = 1; $i < 10; $i++) {
                $s = @getimagesize($base . $imagedir . $i . '.gif');
                if (!$s || $width != $s[0]) {
                    $width = 0;
                }
                if (!$s || $height != $s[1]) {
                    $height = 0;
                }
            }
            if (0 != $width) {
                $imageattr .= ' width="' . $width . '" ';
            }
            if (0 != $height) {
                $imageattr .= ' height="' . $height . '" ';
            }
        }
        $block['imageattr'] = $imageattr;
        return $block;
    }

    // 數字拆成單一字元（給圖檔顯示用）
    private static function digits($cnt): array
    {
        $ret = [];
        $str = (string) $cnt;
        for ($i = 0; $i < strlen($str); $i++) {
            $s = substr($str, $i, 1);
            if (',' != $s) {
                $ret[$i] = $s;
            }
        }
        return empty($ret) ? ['0'] : $ret;
    }

    private static function select(string $sql)
    {
        global $xoopsDB;
        $res = $xoopsDB->query($sql) or Utility::web_error($sql);
        return $res;
    }

    private static function exec(string $sql): void
    {
        global $xoopsDB;
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
    }
}
