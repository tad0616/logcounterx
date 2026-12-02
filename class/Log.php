<?php

namespace XoopsModules\Logcounterx;

use XoopsModules\Tadtools\Utility;

/**
 * 存取記錄（logcounterx_log）的延後解析、忽略標記、清理，以及攻擊紀錄檔。
 */
class Log
{
    public const REBUILD_STEP = 500;

    public const PENDING_WHERE =" WHERE ((agent IS NULL) OR (agent = '') OR (os IS NULL) OR (os = ''))";

    /**
     * 解析記錄的瀏覽器、作業系統、搜尋字與縮寫欄位。
     * @return array [解析筆數, 最小 recid（無則 0）]
     */
    public static function evaluate(string $where = ''): array
    {
        global $xoopsDB;
        if (false !== strpos($where, ';') || false !== strpos($where, "\n")) {
            throw new \InvalidArgumentException('Invalid WHERE clause');
        }
        $table = Tools::table('log');
        $sql = 'SELECT * FROM ' . $table . $where;
        $result = $xoopsDB->query($sql) or Utility::web_error($sql);
        $count = 0;
        $minRecid = 0;
        // 依欄位長度截斷後跳脫：MySQL 嚴格模式下超長值會讓 UPDATE 失敗（非嚴格模式本來就截斷）
        $cut = static fn (string $value, int $length): string => $xoopsDB->escape(mb_substr($value, 0, $length));
        while ($dat = $xoopsDB->fetchArray($result)) {
            $RHShort = $cut(Parser::hostShort((string) $dat['remote_host']), 150);
            $RefShort = ('' != $dat['referer']) ? $cut(Parser::refShort((string) $dat['referer']), 150) : '';
            if (false !== strpos((string) $dat['referer'], '?')) {
                [$RefURL, $Query] = explode('?', $dat['referer'], 2);
                $QWord = $cut(Parser::queryWord($Query, $RefURL), 254);
                $Query = $cut($Query, 150);
            } else {
                $Query = '';
                $QWord = '';
            }
            $Browser = $cut(Parser::browser((string) $dat['user_agent']), 20);
            $OS = $cut(Parser::os((string) $dat['user_agent']), 20);
            $RecID = (int) $dat['recid'];
            $sql1 = 'UPDATE ' . $table . ' SET '
                . " ref_query = '$Query', rh_short = '$RHShort', ref_short = '$RefShort',"
                . " agent = '$Browser', os = '$OS', qword = '$QWord' WHERE recid = $RecID";
            $xoopsDB->queryF($sql1) or Utility::web_error($sql1);
            $count++;
            if (0 == $minRecid || $RecID < $minRecid) {
                $minRecid = $RecID;
            }
        }
        return [$count, $minRecid];
    }

    // 重算報表忽略標記（igflag）；$afterRecid > 0 時只處理之後的記錄
    public static function refreshIgnoreFlags(int $afterRecid = 0): void
    {
        global $xoopsDB;
        $table = Tools::table('log');
        $hosts = $referers = [];
        $robot = 0;
        foreach (Config::rows() as [$name, $value]) {
            if ('IGNORE_HOST' === $name) {
                $hosts[] = $value;
            } elseif ('IGNORE_REFERER' === $name && '' != $value) {
                $referers[] = $value;
            } elseif ('REP_ROBOT' === $name) {
                $robot = (int) $value;
            }
        }
        $and = $afterRecid > 0 ? " AND recid > {$afterRecid}" : '';
        $sqls = ['UPDATE ' . $table . ' SET igflag = 0' . ($afterRecid > 0 ? " WHERE recid > {$afterRecid}" : '')];
        foreach ($hosts as $host) {
            $sqls[] = 'UPDATE ' . $table . " SET igflag = 1 WHERE remote_host like '" . $xoopsDB->escape($host) . "'" . $and;
        }
        foreach ($referers as $referer) {
            $sqls[] = 'UPDATE ' . $table . " SET igflag = 1 WHERE referer like '%" . $xoopsDB->escape($referer) . "%'" . $and;
        }
        if (1 === $robot) {
            $sqls[] = 'UPDATE ' . $table . " SET igflag = 1 WHERE agent LIKE 'Robot%'" . $and;
        } elseif (2 === $robot) {
            $sqls[] = 'UPDATE ' . $table . " SET igflag = 1 WHERE agent NOT LIKE 'Robot%'" . $and;
        }
        foreach ($sqls as $sql) {
            $xoopsDB->queryF($sql) or Utility::web_error($sql);
        }
    }

    // 記錄超過上限時刪掉最舊的
    public static function trim(int $limit): void
    {
        global $xoopsDB;
        if ($limit <= 0) {
            return;
        }
        $table = Tools::table('log');
        $sql = 'SELECT COUNT(recid) FROM ' . $table;
        $res = $xoopsDB->query($sql) or Utility::web_error($sql);
        [$count] = $xoopsDB->fetchRow($res);
        if ($limit >= (int) $count) {
            return;
        }
        $sql = 'SELECT MAX(recid) AS MAXC FROM ' . $table;
        $res = $xoopsDB->query($sql) or Utility::web_error($sql);
        [$max] = $xoopsDB->fetchRow($res);
        $sql = 'DELETE FROM ' . $table . ' WHERE recid <= ' . ((int) $max - $limit);
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
    }

    public static function maxRecid(): int
    {
        global $xoopsDB;
        $sql = 'SELECT MAX(recid) FROM ' . Tools::table('log');
        $res = $xoopsDB->query($sql) or Utility::web_error($sql);
        [$max] = $xoopsDB->fetchRow($res);
        return (int) $max;
    }

    public static function maxAccessCount(): int
    {
        global $xoopsDB;
        $sql = 'SELECT MAX(acccnt) FROM ' . Tools::table('log');
        $res = $xoopsDB->query($sql) or Utility::web_error($sql);
        [$max] = $xoopsDB->fetchRow($res);
        return (int) $max;
    }

    // 重新解析用：[最小 recid, 最大 recid, 筆數]
    public static function range(): array
    {
        global $xoopsDB;
        $sql = 'SELECT MIN(recid), MAX(recid), COUNT(recid) FROM ' . Tools::table('log');
        $res = $xoopsDB->query($sql) or Utility::web_error($sql);
        return array_map('intval', $xoopsDB->fetchRow($res));
    }

    /**
     * 重新解析一批記錄（recid 從 $from 起 REBUILD_STEP 筆）；最後一批更新報表起點並重算忽略標記。
     * @return bool 是否已處理到 $max
     */
    public static function rebuildStep(int $from, int $max): bool
    {
        if ($from + self::REBUILD_STEP > $max) {
            self::evaluate(" WHERE ($from <= recid) AND (recid <= $max)");
            Config::set('LAST_REPORT_RECID', $max);
            // 瀏覽器欄位重新判斷後，機器人忽略標記要全部重算
            self::refreshIgnoreFlags();
            return true;
        }
        self::evaluate(" WHERE ($from <= recid) AND (recid < " . ($from + self::REBUILD_STEP) . ')');
        return false;
    }

    // 清空已解析欄位，讓 evaluate() 重新處理
    public static function resetParsed(): void
    {
        global $xoopsDB;
        $sql = 'UPDATE ' . Tools::table('log') . " SET agent = '', os = '', qword = ''";
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
    }

    public static function attackLogFile(): string
    {
        global $xoopsDB;
        return XOOPS_CACHE_PATH . '/logcounterx_' . md5(XOOPS_URL . XOOPS_ROOT_PATH . $xoopsDB->prefix('')) . '.txt';
    }

    // 查詢字串含腳本特徵時記入攻擊紀錄檔（新的在前）
    public static function recordAttack(): void
    {
        $queryString = $_SERVER['QUERY_STRING'] ?? '';
        if ('' == $queryString) {
            return;
        }
        if (!preg_match('/(<script|javascript:|vbscript:|about:| xoops_")/i', str_replace(chr(0), '', urldecode($queryString)))) {
            return;
        }
        $file = self::attackLogFile();
        // ponytail: 只保留最新 64KB，避免訪客灌爆檔案；需要完整歷史時改成輪替檔
        $old = file_exists($file) ? (string) file_get_contents($file, false, null, 0, 65536) : '';
        // 截到最後一個完整換行，不留被切斷的半列
        $pos = strrpos($old, "\n");
        $old = false === $pos ? '' : substr($old, 0, $pos + 1);
        $fields = [
            $_SERVER['HTTP_REFERER'] ?? '',
            $_SERVER['REMOTE_HOST'] ?? ($_SERVER['REMOTE_ADDR'] ?? ''),
            ($_SERVER['PATH_INFO'] ?? '') . '?' . $queryString,
        ];
        // Tab／換行會讓 TSV 欄位錯位或偽造紀錄列
        $fields = str_replace(["\t", "\r", "\n"], ' ', $fields);
        $line = date('Y-m-d H:i:s', time()) . "\t" . implode("\t", $fields) . "\n";
        file_put_contents($file, $line . $old, LOCK_EX);
    }

    // 攻擊紀錄 [[時間, Referer, 主機, 請求], ...]（未跳脫）
    public static function attackLog(): array
    {
        $file = self::attackLogFile();
        if (!file_exists($file)) {
            return [];
        }
        $rows = [];
        foreach (explode("\n", (string) file_get_contents($file)) as $line) {
            if ('' == trim($line)) {
                continue;
            }
            $rows[] = array_pad(explode("\t", $line, 4), 4, '');
        }
        return $rows;
    }

    public static function deleteAttackLog(): void
    {
        $file = self::attackLogFile();
        if (file_exists($file)) {
            unlink($file);
        }
    }
}
