<?php

namespace XoopsModules\Logcounterx;

use XoopsModules\Tadtools\Utility;

/**
 * 前台報表與後台統計的查詢。
 * 報表各段依 REP_* 設定與使用者層級（Tools::userLevel()）決定是否顯示。
 */
class Report
{
    // 名稱顯示長度上限（mb_strwidth 寬度）
    public const SHORT_LENGTH = 64;

    // 報表各段的樣板變數；無權限顯示的段落值為 null，樣板不必處理未定義變數
    public const SECTIONS = ['ref_short', 'qword', 'os', 'browser', 'recent', 'record', 'weekday', 'hours', 'host', 'uname', 'referer', 'referer2', 'pathinfo'];

    /**
     * 報表樣板變數 名稱 => 值
     */
    public static function build(int $usr): array
    {
        $CONF = Config::all();
        unset($CONF['IGNORE_HOST'], $CONF['IGNORE_REFERER']);

        // 先處理上次報表之後的新記錄：解析欄位、重算忽略標記、清理超量記錄
        $last = (int) ($CONF['LAST_REPORT_RECID'] ?? 0);
        $max = Log::maxRecid();
        [$evaluated, $minRecid] = Log::evaluate(Log::PENDING_WHERE);
        // 沒有新記錄也沒有待解析記錄時不必寫入
        if ($evaluated > 0 || $max !== $last) {
            Config::set('LAST_REPORT_RECID', $max);
            if ($evaluated > 0 && $minRecid <= $last) {
                $last = $minRecid - 1;
            }
            Log::refreshIgnoreFlags(max(0, $last));
        }
        Log::trim((int) ($CONF['LOG_LIMIT'] ?? 0));

        $limits = [Tools::USER_GUEST => 'REP_ROWLIMIT', Tools::USER_MEMBER => 'REP_ROWLIMIT_USR', Tools::USER_ADMIN => 'REP_ROWLIMIT_ADM'];
        $CONF['DATA_LIMIT'] = $CONF[$limits[$usr]] ?? 30;
        $CONF['MyUserType'] = $usr;
        $can = static fn (string $key): bool => $usr >= (int) ($CONF[$key] ?? 3);
        $limit = (int) $CONF['DATA_LIMIT'];
        $width = (int) ($CONF['MAX_WIDTH'] ?? 240);

        $log = Tools::table('log');
        $cnt = Tools::table('count');
        $vars = ['cfg' => $CONF] + array_fill_keys(self::SECTIONS, null);

        $row = self::fetch('SELECT COUNT(recid) FROM ' . $log);
        $vars['log_count'] = $row[0] ?? 0;
        $row = self::fetch('SELECT MAX(accday) AS LDAY, MIN(accday) AS SDAY FROM ' . $log . '  WHERE igflag = 0');
        $vars['lastday'] = $row[0] ?? null;
        $vars['strtday'] = $row[1] ?? null;

        // 依欄位分組的排行（Referer 縮寫、搜尋字、OS、瀏覽器）
        foreach ([
            'ref_short' => ['REP_R2', 'ref_short', _LCX_BY_R2],
            'qword'     => ['REP_QW', 'qword', _LCX_BY_QW],
            'os'        => ['REP_OS', 'os', _LCX_BY_OS],
            'browser'   => ['REP_BR', 'agent', _LCX_BY_BR],
        ] as $var => [$key, $col, $title]) {
            if ($can($key)) {
                $vars[$var] = ['Title' => $title, 'Data' => self::logData(self::groupSql($col), $limit, $width, $CONF)];
            }
        }

        // 每日：最近幾天、最高紀錄
        $MaxDayCount = 0;
        if ($can('REP_RC') || $can('REP_DR')) {
            $row = self::fetch('SELECT MAX(cnt) FROM ' . $cnt . " WHERE ymd like '20%'");
            $MaxDayCount = (int) ($row[0] ?? 0);
        }
        if ($MaxDayCount > 0 && $can('REP_RC')) {
            $vars['recent'] = ['Title' => _LCX_BY_RC, 'Data' => self::dayData('SELECT ymd, cnt, robot FROM ' . $cnt . " WHERE ymd like '20%' ORDER BY ymd DESC", $limit, $width, $MaxDayCount)];
        }
        if ($MaxDayCount > 0 && $can('REP_DR')) {
            $vars['record'] = ['Title' => _LCX_BY_DR, 'Data' => self::dayData('SELECT ymd, cnt, robot FROM ' . $cnt . " WHERE ymd like '20%' ORDER BY cnt DESC, ymd DESC", $limit, $width, $MaxDayCount)];
        }

        // 星期
        if ($can('REP_WD')) {
            $temp = self::logData('SELECT (DAYOFWEEK(ymd) - 1) AS W, SUM(cnt) as C, 1 AS DUMMY FROM ' . $cnt . " WHERE ymd like '20%' GROUP BY W ORDER BY W", 7, $width, $CONF);
            $names = [_LCX_Sun, _LCX_Mon, _LCX_Tue, _LCX_Wed, _LCX_Thu, _LCX_Fri, _LCX_Sat];
            $data = [];
            for ($i = 0; $i < 7; $i++) {
                $data[$i] = ['Width' => 0, 'Count' => 0, 'FormattedCount' => 0, 'Percent' => 0];
                foreach ($temp as $t) {
                    if (isset($t['Name']) && $t['Name'] == (string) $i) {
                        $data[$i] = $t;
                    }
                }
                $data[$i]['Name'] = $names[$i];
            }
            $vars['weekday'] = ['Title' => _LCX_BY_WD, 'Data' => $data];
        }

        // 時段
        if ($can('REP_TM')) {
            $vars['hours'] = ['Title' => _LCX_BY_TM, 'Data' => self::hourData($width)];
        }

        // 主機、帳號
        if ($can('REP_HN')) {
            $vars['host'] = ['Title' => _LCX_BY_HN, 'Data' => self::logData(self::groupSql('rh_short'), $limit, $width, $CONF)];
        }
        if ($can('REP_UN')) {
            $vars['uname'] = ['Title' => _LCX_BY_UN, 'Data' => self::logData(self::groupSql('uname'), $limit, $width, $CONF)];
        }

        // 完整 Referer：全部、排除機器人與搜尋引擎
        if ($can('REP_RF')) {
            $base = 'SELECT referer AS NAM, COUNT(recid) AS CNT, 1 AS DUMMY FROM ' . $log . " WHERE (igflag = 0) AND (referer like 'http%')";
            $vars['referer'] = ['Title' => _LCX_BY_RF, 'Data' => self::refererData($base . ' GROUP BY NAM ORDER BY MAX(acccnt) DESC', $limit, $width, $CONF)];
            $vars['referer2'] = ['Title' => _LCX_BY_RF, 'Data' => self::refererData($base . " AND (agent NOT LIKE 'Robot%') AND (qword = '') GROUP BY NAM ORDER BY MAX(acccnt) DESC", $limit, $width, $CONF)];
        }

        // 瀏覽頁面
        if ($can('REP_PI')) {
            $vars['pathinfo'] = ['Title' => _LCX_BY_PI, 'Data' => self::logData(self::groupSql('path_info'), $limit, (int) ($width / 5), $CONF)];
        }

        return $vars;
    }

    // 後台：瀏覽器／OS 判斷結果一覽（依 UA 分組）
    public static function userAgents(): array
    {
        global $xoopsDB;
        $sql = 'SELECT user_agent, MAX(agent) AS agent, MAX(os) AS os, MAX(accday) as last, COUNT(recid) as cnt FROM ' . Tools::table('log') . ' GROUP BY user_agent ORDER BY cnt DESC';
        $res = $xoopsDB->query($sql) or Utility::web_error($sql);
        $rows = [];
        while ($d = $xoopsDB->fetchArray($res)) {
            $d['robot'] = (bool) preg_match('/Robot/i', (string) $d['agent']);
            $rows[] = $d;
        }
        return $rows;
    }

    /**
     * 後台：搜尋字統計（2～4 個詞的拆開計，長字串另列）
     * @return array ['words' => 群組, 'long' => 群組]，群組格式見 groupByCount()
     */
    public static function queryWords(): array
    {
        global $xoopsDB;
        $words = $long = [];
        $mb = extension_loaded('mbstring');
        $norm = static function (string $s, string $kana) use ($mb): string {
            if ($mb) {
                return mb_strtolower(trim(mb_convert_kana($s, $kana, _CHARSET)), _CHARSET);
            }
            return strtolower(trim($s));
        };
        $sql = 'SELECT qword FROM ' . Tools::table('log') . " WHERE qword <> ''";
        $res = $xoopsDB->query($sql) or Utility::web_error($sql);
        while ($row = $xoopsDB->fetchRow($res)) {
            $d = (string) $row[0];
            $spaces = substr_count($d, ' ');
            if (0 < $spaces && $spaces < 4) {
                foreach (explode(' ', $d) as $q) {
                    $q = $norm($q, 'asKV');
                    if (strlen($q) > 20) {
                        $long[$q] = ($long[$q] ?? 0) + 1;
                    } elseif ('' != $q) {
                        $words[$q] = ($words[$q] ?? 0) + 1;
                    }
                }
            } elseif (strlen($d) > 20) {
                $long[$d] = ($long[$d] ?? 0) + 1;
            } elseif ('' != trim($d)) {
                $d = $norm($d, 'aKV');
                $words[$d] = ($words[$d] ?? 0) + 1;
            }
        }
        return ['words' => self::groupByCount($words), 'long' => self::groupByCount($long)];
    }

    // [字 => 次數] 轉為 [['count' => 次數, 'words' => [字...]], ...]，次數由多到少、同次數依字排序
    private static function groupByCount(array $counts): array
    {
        ksort($counts);
        arsort($counts, SORT_NUMERIC);
        $groups = [];
        foreach ($counts as $word => $count) {
            $groups[$count]['count'] = $count;
            $groups[$count]['words'][] = (string) $word;
        }
        return array_values($groups);
    }

    private static function groupSql(string $col): string
    {
        return "SELECT $col AS NAM, COUNT(recid) AS CNT, MAX(recid) AS REC FROM " . Tools::table('log')
            . " WHERE ((igflag = 0) AND ($col <> '') AND ($col IS NOT NULL))"
            . ' GROUP BY NAM ORDER BY CNT DESC, REC DESC';
    }

    private static function fetch(string $sql)
    {
        global $xoopsDB;
        $res = $xoopsDB->query($sql) or Utility::web_error($sql);
        return $xoopsDB->fetchRow($res) ?: [];
    }

    // 3.0 版 index.php 的 set_log_data()：名稱、外部連結、次數、長條寬度與百分比
    private static function logData(string $sql, int $limit, int $imgw, array $CONF): array
    {
        global $xoopsDB;
        $res = $xoopsDB->query($sql, $limit) or Utility::web_error($sql);
        $data = [];
        $MaxCount = $SumCount = 0;
        $showLink = (int) ($CONF['REP_LINK'] ?? 3) <= (int) $CONF['MyUserType'];
        while ($row = $xoopsDB->fetchRow($res)) {
            $MyName = (string) $row[0];
            $MyCount = (int) $row[1];
            $SumCount += $MyCount;
            $MaxCount = max($MaxCount, $MyCount);
            $data[] = [
                'Name'           => htmlspecialchars($MyName),
                'RowName'        => $MyName,
                'ShortName'      => htmlspecialchars(self::shorten($MyName)),
                'Link'           => $showLink ? self::link($MyName) : '',
                'Count'          => $MyCount,
                'FormattedCount' => number_format($MyCount),
            ];
        }
        if ($MaxCount > 0) {
            foreach ($data as $i => $d) {
                $data[$i]['Width'] = ceil($imgw * $d['Count'] / $MaxCount);
                $data[$i]['Percent'] = round($d['Count'] * 100 / $SumCount);
            }
        }
        return $data;
    }

    // 只連到公開網址（排除內網、無網域的主機）；整段已跳脫，可直接放進 href
    private static function link(string $name): string
    {
        if (!preg_match('/^(http:\/\/|https:\/\/)([^\?]+)/', $name, $m1)) {
            return '';
        }
        // 取主機比對：無路徑、帶 port 的網址也要擋（不含 . 的主機名稱與 IPv6 一併排除）
        $host = (string) parse_url($name, PHP_URL_HOST);
        if (false === strpos($host, '.') || preg_match('/^(10|127|172)\.|^192\.168\.|^169\.254\./', $host)) {
            return '';
        }
        // 只用 ENT_QUOTES：編碼無效時回傳空字串，就不產生連結
        $link = htmlspecialchars($m1[1] . $m1[2], ENT_QUOTES);
        if ('' === $link) {
            return '';
        }
        if (preg_match('/^([^\?]+)(\?)(.+)$/', $name, $m2)) {
            $qstr = $m2[3];
            if (false !== strpos($qstr, '=')) {
                $parts = [];
                foreach (explode('&', $qstr) as $pair) {
                    [$key, $val] = array_pad(explode('=', $pair, 2), 2, '');
                    $parts[] = htmlspecialchars($key) . '=' . urlencode($val);
                }
                $qstr = implode('&amp;', $parts);
            } else {
                $qstr = urlencode($qstr);
            }
            $link .= '?' . $qstr;
        }
        return $link;
    }

    private static function shorten(string $name): string
    {
        if (extension_loaded('mbstring')) {
            return mb_strwidth($name) > self::SHORT_LENGTH ? mb_strimwidth($name, 0, self::SHORT_LENGTH - 3, ' ..') : $name;
        }
        return strlen($name) > self::SHORT_LENGTH ? substr($name, 0, self::SHORT_LENGTH - 3) . ' ..' : $name;
    }

    private static function dayData(string $sql, int $limit, int $width, int $max): array
    {
        global $xoopsDB;
        $res = $xoopsDB->query($sql, $limit) or Utility::web_error($sql);
        $data = [];
        while ($row = $xoopsDB->fetchRow($res)) {
            $count = (int) $row[1];
            $robot = (int) $row[2];
            $data[] = [
                'Name'           => htmlspecialchars((string) $row[0]),
                'Count'          => $count,
                'FormattedCount' => number_format($count),
                'Robot'          => $robot,
                'NoRobot'        => $count - $robot,
                'Width'          => ceil($width * $count / $max),
                'RobotWidth'     => ceil($width * $robot / $max),
                'NoRobotWidth'   => ceil($width * ($count - $robot) / $max),
            ];
        }
        return $data;
    }

    private static function hourData(int $width): array
    {
        global $xoopsDB;
        $data = [];
        for ($i = 0; $i < 24; $i++) {
            $data[$i] = ['Name' => sprintf('%02d', $i), 'Count' => 0, 'FormattedCount' => 0, 'Robot' => 0, 'NoRobot' => 0];
        }
        $sum = $max = 0;
        $sql = 'SELECT hour AS H, cnt AS C, robot AS R, 1 AS DUMMY FROM ' . Tools::table('hours') . ' ORDER BY hour';
        $res = $xoopsDB->query($sql) or Utility::web_error($sql);
        while ($row = $xoopsDB->fetchRow($res)) {
            $i = (int) $row[0];
            if ($i < 0 || 23 < $i) {
                continue;
            }
            $count = (int) $row[1];
            $robot = (int) $row[2];
            $data[$i]['Count'] = $count;
            $data[$i]['FormattedCount'] = number_format($count);
            $data[$i]['Robot'] = $robot;
            $data[$i]['NoRobot'] = $count - $robot;
            $sum += $count;
            $max = max($max, $count);
        }
        $sum = $sum ?: 1;
        $max = $max ?: 1;
        for ($i = 0; $i < 24; $i++) {
            $data[$i]['Percent'] = round($data[$i]['Count'] * 100 / $sum);
            $data[$i]['Width'] = ceil($width * $data[$i]['Count'] / $max);
            $data[$i]['RobotWidth'] = ceil($width * $data[$i]['Robot'] / $max);
            $data[$i]['NoRobotWidth'] = ceil($width * ($data[$i]['Count'] - $data[$i]['Robot']) / $max);
        }
        return $data;
    }

    // 完整 Referer：略過 unknown 與灌水網址，名稱轉網站編碼
    private static function refererData(string $sql, int $limit, int $width, array $CONF): array
    {
        $data = [];
        foreach (self::logData($sql, $limit, (int) ($width / 5), $CONF) as $d) {
            $name = $d['RowName'];
            if ('unknown' == $name || false !== strpos($name, '++++++++++')) {
                continue;
            }
            if (extension_loaded('mbstring') && '' != mb_detect_encoding($name, 'auto')) {
                $name = mb_convert_encoding($name, _CHARSET, 'auto');
            }
            $data[] = [
                'Name'           => htmlspecialchars($name),
                'Link'           => $d['Link'],
                'Count'          => $d['Count'],
                'FormattedCount' => $d['FormattedCount'],
                'ShortName'      => htmlspecialchars(self::shorten($name)),
                'Width'          => $width,
            ];
        }
        return $data;
    }
}
