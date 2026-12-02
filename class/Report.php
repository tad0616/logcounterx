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
        $vars['log_count_formatted'] = number_format((int) $vars['log_count']);
        $vars['total_count'] = number_format(Counter::total());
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
                $data[$i] = ['Width' => 0, 'BarPercent' => 0, 'Count' => 0, 'FormattedCount' => 0, 'Percent' => 0];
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

        $vars['dashboard'] = self::dashboardData($vars, $CONF, (int) $vars['log_count']);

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
                $data[$i]['BarPercent'] = (int) round($d['Count'] * 100 / $MaxCount);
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
        $max = $max ?: 1;
        while ($row = $xoopsDB->fetchRow($res)) {
            $count = (int) $row[1];
            $robot = (int) $row[2];
            $noRobot = max(0, $count - $robot);
            $noRobotPct = (int) round($noRobot * 100 / $max);
            $robotPct = (int) round($robot * 100 / $max);
            if ($noRobotPct + $robotPct > 100) {
                $robotPct = max(0, 100 - $noRobotPct);
            }
            $data[] = [
                'Name'             => htmlspecialchars((string) $row[0]),
                'Count'            => $count,
                'FormattedCount'   => number_format($count),
                'Robot'            => $robot,
                'NoRobot'          => $noRobot,
                'FormattedRobot'   => number_format($robot),
                'FormattedNoRobot' => number_format($noRobot),
                'Width'            => ceil($width * $count / $max),
                'RobotWidth'       => ceil($width * $robot / $max),
                'NoRobotWidth'     => ceil($width * $noRobot / $max),
                'BarPercent'       => (int) round($count * 100 / $max),
                'NoRobotPercent'   => $noRobotPct,
                'RobotPercent'     => $robotPct,
            ];
        }
        return $data;
    }

    private static function hourData(int $width): array
    {
        global $xoopsDB;
        $data = [];
        for ($i = 0; $i < 24; $i++) {
            $data[$i] = [
                'Name'             => sprintf('%02d', $i),
                'Count'            => 0,
                'FormattedCount'   => 0,
                'Robot'            => 0,
                'NoRobot'          => 0,
                'FormattedRobot'   => '0',
                'FormattedNoRobot' => '0',
                'BarPercent'       => 0,
                'NoRobotPercent'   => 0,
                'RobotPercent'     => 0,
            ];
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
            $noRobot = max(0, $count - $robot);
            $data[$i]['Count'] = $count;
            $data[$i]['FormattedCount'] = number_format($count);
            $data[$i]['Robot'] = $robot;
            $data[$i]['NoRobot'] = $noRobot;
            $data[$i]['FormattedRobot'] = number_format($robot);
            $data[$i]['FormattedNoRobot'] = number_format($noRobot);
            $sum += $count;
            $max = max($max, $count);
        }
        $sum = $sum ?: 1;
        $max = $max ?: 1;
        for ($i = 0; $i < 24; $i++) {
            $noRobotPct = (int) round($data[$i]['NoRobot'] * 100 / $max);
            $robotPct = (int) round($data[$i]['Robot'] * 100 / $max);
            if ($noRobotPct + $robotPct > 100) {
                $robotPct = max(0, 100 - $noRobotPct);
            }
            $data[$i]['Percent'] = round($data[$i]['Count'] * 100 / $sum);
            $data[$i]['Width'] = ceil($width * $data[$i]['Count'] / $max);
            $data[$i]['RobotWidth'] = ceil($width * $data[$i]['Robot'] / $max);
            $data[$i]['NoRobotWidth'] = ceil($width * $data[$i]['NoRobot'] / $max);
            $data[$i]['BarPercent'] = (int) round($data[$i]['Count'] * 100 / $max);
            $data[$i]['NoRobotPercent'] = $noRobotPct;
            $data[$i]['RobotPercent'] = $robotPct;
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

    /**
     * 儀表板四層摘要：圓環指標、Overview 總覽格、環境圖示磚、近日流量 SVG 曲線圖
     */
    private static function dashboardData(array $vars, array $CONF, int $storedLogs): array
    {
        $cntTable = Tools::table('count');
        $logTable = Tools::table('log');
        $nowtime = time() + (int) ($CONF['TIME_OFFSET'] ?? 0) * 3600;
        $noRobot = !empty($CONF['NO_ROBOT_COUNT']);

        $totalRow = self::fetch("SELECT cnt, robot FROM $cntTable WHERE (ymd = '1111-11-11') OR (ymd = '1111/11/11')");
        $totalCnt = (int) ($totalRow[0] ?? 0);
        $totalRobot = (int) ($totalRow[1] ?? 0);
        $totalHuman = $noRobot ? $totalCnt : max(0, $totalCnt - $totalRobot);

        $todayRow = self::fetch("SELECT cnt FROM $cntTable WHERE ymd = '" . date('Y-m-d', $nowtime) . "'");
        $todayCnt = (int) ($todayRow[0] ?? 0);

        $ydayRow = self::fetch("SELECT cnt FROM $cntTable WHERE ymd = '" . date('Y-m-d', $nowtime - 86400) . "'");
        $yesterdayCnt = (int) ($ydayRow[0] ?? 0);

        $weekRow = self::fetch("SELECT SUM(cnt) FROM $cntTable WHERE ymd >= '" . date('Y-m-d', $nowtime - 86400 * (int) date('w', $nowtime)) . "'");
        $weekCnt = (int) ($weekRow[0] ?? 0);

        $monthRow = self::fetch("SELECT SUM(cnt) FROM $cntTable WHERE (ymd LIKE '" . date('Y-m-%', $nowtime) . "') OR (ymd LIKE '" . date('Y/m/%', $nowtime) . "')");
        $monthCnt = (int) ($monthRow[0] ?? 0);

        $aggRow = self::fetch("SELECT COUNT(ymd), SUM(cnt), MAX(cnt) FROM $cntTable WHERE ymd > '1111-11-11'");
        $days = (int) ($aggRow[0] ?? 0);
        $sumDaysCnt = (int) ($aggRow[1] ?? 0);
        $peakCnt = (int) ($aggRow[2] ?? 0);
        $avgCnt = ($days > 0 && $sumDaysCnt > 0) ? (int) ceil($sumDaysCnt / $days) : 0;

        $validRow = self::fetch("SELECT COUNT(recid) FROM $logTable WHERE igflag = 0");
        $validLogs = (int) ($validRow[0] ?? 0);

        // 第 1 層：4 張圓環進度卡
        $humanPct = $totalCnt > 0 ? min(100, (int) round($totalHuman * 100 / $totalCnt)) : 0;
        $peakRef = $peakCnt > 0 ? $peakCnt : $avgCnt;
        $todayPct = ($todayCnt > 0 && $peakRef > 0) ? min(100, (int) round($todayCnt * 100 / $peakRef)) : 0;

        $logLimit = (int) ($CONF['LOG_LIMIT'] ?? 0);
        if ($logLimit > 0) {
            $ring3 = [
                'title'   => _LCX_RING_LOG,
                'percent' => min(100, (int) round($storedLogs * 100 / $logLimit)),
                'accent'  => number_format($storedLogs),
                'rest'    => '/ ' . number_format($logLimit),
                'sub'     => '',
            ];
        } else {
            $ring3 = [
                'title'   => _LCX_RING_LOG_VALID,
                'percent' => $storedLogs > 0 ? min(100, (int) round($validLogs * 100 / $storedLogs)) : 0,
                'accent'  => number_format($validLogs),
                'rest'    => '/ ' . number_format($storedLogs),
                'sub'     => '',
            ];
        }

        // 第 4 環依權限順延，不暴露未授權區段
        $ring4 = [
            'title'   => _LCX_OV_MONTH,
            'percent' => $totalCnt > 0 ? min(100, (int) round($monthCnt * 100 / $totalCnt)) : 0,
            'accent'  => number_format($monthCnt),
            'rest'    => '/ ' . number_format($totalCnt),
            'sub'     => _LCX_OV_TOTAL,
        ];
        if (!empty($vars['browser']['Data'][0])) {
            $top = $vars['browser']['Data'][0];
            $sum = array_sum(array_column($vars['browser']['Data'], 'Count'));
            $ring4 = [
                'title'   => $vars['browser']['Title'],
                'percent' => min(100, (int) ($top['Percent'] ?? 0)),
                'accent'  => $top['FormattedCount'],
                'rest'    => '/ ' . number_format($sum),
                'sub'     => $top['ShortName'],
            ];
        } elseif (!empty($vars['os']['Data'][0])) {
            $top = $vars['os']['Data'][0];
            $sum = array_sum(array_column($vars['os']['Data'], 'Count'));
            $ring4 = [
                'title'   => $vars['os']['Title'],
                'percent' => min(100, (int) ($top['Percent'] ?? 0)),
                'accent'  => $top['FormattedCount'],
                'rest'    => '/ ' . number_format($sum),
                'sub'     => $top['ShortName'],
            ];
        } elseif (!empty($vars['hours']['Data'])) {
            $peakHour = self::maxCountItem($vars['hours']['Data']);
            if ($peakHour && $peakHour['Count'] > 0) {
                $sum = array_sum(array_column($vars['hours']['Data'], 'Count'));
                $ring4 = [
                    'title'   => _LCX_OV_PEAK_HOUR,
                    'percent' => min(100, (int) ($peakHour['Percent'] ?? 0)),
                    'accent'  => $peakHour['FormattedCount'],
                    'rest'    => '/ ' . number_format($sum),
                    'sub'     => $peakHour['Name'] . ':00',
                ];
            }
        }

        $rings = [
            [
                'title'   => _LCX_RING_HUMAN,
                'percent' => $humanPct,
                'accent'  => number_format($totalHuman),
                'rest'    => '/ ' . number_format($totalCnt),
                'sub'     => '',
            ],
            [
                'title'   => _LCX_RING_TODAY,
                'percent' => $todayPct,
                'accent'  => number_format($todayCnt),
                'rest'    => '/ ' . number_format($peakRef),
                'sub'     => '',
            ],
            $ring3,
            $ring4,
        ];

        // 第 2 層：Overview 指標格
        $periodStr = (!empty($vars['strtday']) || !empty($vars['lastday']))
            ? (($vars['strtday'] ?? '') . ' → ' . ($vars['lastday'] ?? ''))
            : '-';

        $overview = [
            [
                'icon'            => 'fa-solid fa-users',
                'title'           => _LCX_OV_VISITS,
                'primary_label'   => _LCX_OV_TODAY,
                'primary_value'   => number_format($todayCnt),
                'secondary_label' => _LCX_OV_YESTERDAY,
                'secondary_value' => number_format($yesterdayCnt),
                'footer_label'    => _LCX_OV_TOTAL,
                'footer_value'    => number_format($totalCnt),
            ],
            [
                'icon'            => 'fa-regular fa-calendar-days',
                'title'           => _LCX_OV_PERIOD,
                'primary_label'   => _LCX_OV_WEEK,
                'primary_value'   => number_format($weekCnt),
                'secondary_label' => _LCX_OV_MONTH,
                'secondary_value' => number_format($monthCnt),
                'footer_label'    => _LCX_OV_AVE,
                'footer_value'    => number_format($avgCnt),
            ],
            [
                'icon'            => 'fa-solid fa-database',
                'title'           => _LCX_OV_LOGS,
                'primary_label'   => _LCX_OV_VALID,
                'primary_value'   => number_format($validLogs),
                'secondary_label' => _LCX_OV_STORED,
                'secondary_value' => number_format($storedLogs),
                'footer_label'    => _LCX_PERIOD,
                'footer_value'    => $periodStr,
            ],
        ];

        if (!empty($vars['record']['Data'][0])) {
            $topRec = $vars['record']['Data'][0];
            $overview[] = [
                'icon'            => 'fa-solid fa-trophy',
                'title'           => _LCX_OV_PEAK_DAY,
                'primary_label'   => $topRec['Name'],
                'primary_value'   => $topRec['FormattedCount'],
                'secondary_label' => _LCX_HUMAN,
                'secondary_value' => $topRec['FormattedNoRobot'] ?? $topRec['FormattedCount'],
                'footer_label'    => _LCX_ROBOT,
                'footer_value'    => $noRobot ? '0' : ($topRec['FormattedRobot'] ?? '0'),
            ];
        }

        if (!empty($vars['hours']['Data'])) {
            $peakHour = self::maxCountItem($vars['hours']['Data']);
            if ($peakHour && $peakHour['Count'] > 0) {
                $overview[] = [
                    'icon'            => 'fa-regular fa-clock',
                    'title'           => _LCX_OV_PEAK_HOUR,
                    'primary_label'   => $peakHour['Name'] . ':00',
                    'primary_value'   => $peakHour['FormattedCount'],
                    'secondary_label' => _LCX_RATIO_COL,
                    'secondary_value' => ($peakHour['Percent'] ?? 0) . '%',
                    'footer_label'    => _LCX_HUMAN,
                    'footer_value'    => $peakHour['FormattedNoRobot'] ?? $peakHour['FormattedCount'],
                ];
            }
        }

        if (!empty($vars['ref_short']['Data'][0])) {
            $topRef = $vars['ref_short']['Data'][0];
            $overview[] = [
                'icon'            => 'fa-solid fa-share-nodes',
                'title'           => _LCX_OV_TOP_REF,
                'primary_label'   => $topRef['ShortName'],
                'primary_value'   => $topRef['FormattedCount'],
                'secondary_label' => _LCX_RATIO_COL,
                'secondary_value' => ($topRef['Percent'] ?? 0) . '%',
                'footer_label'    => _LCX_OV_SOURCES,
                'footer_value'    => (string) count($vars['ref_short']['Data']),
            ];
        }

        // 第 3 層左卡：訪客環境（OS + 瀏覽器品牌圖示磚）
        $clients = null;
        if (!empty($vars['os']) || !empty($vars['browser'])) {
            $clients = ['groups' => []];
            foreach (['os', 'browser'] as $group) {
                if (empty($vars[$group])) {
                    continue;
                }
                $items = [];
                foreach ($vars[$group]['Data'] as $row) {
                    $row['Icon'] = self::clientBrandIcon((string) ($row['RowName'] ?? ''), $group);
                    $items[] = $row;
                }
                $clients['groups'][] = [
                    'key'      => $group,
                    'title'    => $vars[$group]['Title'],
                    'top'      => array_slice($items, 0, 6),
                    'items'    => $items,
                    'has_more' => count($items) > 6,
                ];
            }
        }

        // 第 3 層右卡：近日每日流量趨勢（純 SVG 曲線面積圖）
        $recentChart = null;
        if (!empty($vars['recent'])) {
            $recentChart = self::buildRecentAreaChart($vars['recent']['Data'], $noRobot);
            $recentChart['title'] = $vars['recent']['Title'];
        }

        return [
            'rings'        => $rings,
            'overview'     => $overview,
            'clients'      => $clients,
            'recent_chart' => $recentChart,
        ];
    }

    private static function maxCountItem(array $items): ?array
    {
        $best = null;
        foreach ($items as $item) {
            if (null === $best || ($item['Count'] ?? 0) > ($best['Count'] ?? 0)) {
                $best = $item;
            }
        }
        return $best;
    }

    private static function clientBrandIcon(string $name, string $group): string
    {
        $n = strtolower($name);
        if (str_contains($n, 'robot') || str_contains($n, 'bot') || str_contains($n, 'crawler') || str_contains($n, 'spider')) {
            return 'fa-solid fa-robot';
        }
        if ('os' === $group) {
            if (str_contains($n, 'win')) {
                return 'fa-brands fa-windows';
            }
            if (str_contains($n, 'mac') || str_contains($n, 'ios') || str_contains($n, 'iphone') || str_contains($n, 'ipad') || str_contains($n, 'apple')) {
                return 'fa-brands fa-apple';
            }
            if (str_contains($n, 'android')) {
                return 'fa-brands fa-android';
            }
            if (str_contains($n, 'ubuntu')) {
                return 'fa-brands fa-ubuntu';
            }
            if (str_contains($n, 'fedora')) {
                return 'fa-brands fa-fedora';
            }
            if (str_contains($n, 'linux') || str_contains($n, 'unix') || str_contains($n, 'bsd')) {
                return 'fa-brands fa-linux';
            }
            return 'fa-solid fa-desktop';
        }
        if (str_contains($n, 'edge') || str_contains($n, 'edg')) {
            return 'fa-brands fa-edge';
        }
        if (str_contains($n, 'chrome') || str_contains($n, 'crios')) {
            return 'fa-brands fa-chrome';
        }
        if (str_contains($n, 'firefox') || str_contains($n, 'fxios')) {
            return 'fa-brands fa-firefox-browser';
        }
        if (str_contains($n, 'safari')) {
            return 'fa-brands fa-safari';
        }
        if (str_contains($n, 'opera') || str_contains($n, 'opr')) {
            return 'fa-brands fa-opera';
        }
        if (str_contains($n, 'msie') || str_contains($n, 'explorer') || str_contains($n, 'trident')) {
            return 'fa-brands fa-internet-explorer';
        }
        return 'fa-solid fa-globe';
    }

    private static function buildRecentAreaChart(array $rows, bool $noRobot): array
    {
        if (empty($rows)) {
            return ['has_data' => false, 'no_robot' => $noRobot];
        }

        // recent 原為日期由新到舊，曲線圖依時間由舊到新排列（最多 30 日）
        $chronological = array_reverse($rows);
        if (count($chronological) > 30) {
            $chronological = array_slice($chronological, -30);
        }

        $sumTotal = $sumHuman = $sumRobot = $maxVal = $maxTotal = 0;
        foreach ($chronological as $r) {
            $cnt = (int) ($r['Count'] ?? 0);
            $hum = $noRobot ? $cnt : (int) ($r['NoRobot'] ?? 0);
            $rob = $noRobot ? 0 : (int) ($r['Robot'] ?? 0);
            $sumTotal += $cnt;
            $sumHuman += $hum;
            $sumRobot += $rob;
            $maxTotal = max($maxTotal, $cnt);
            $maxVal = max($maxVal, $hum, $rob);
        }
        $n = count($chronological);
        $avgDay = $n > 0 ? (int) round($sumTotal / $n) : 0;

        // 計算整齊的 Y 軸上限（4 等分）
        if ($maxVal <= 4) {
            $yMax = 4;
        } else {
            $rawStep = $maxVal / 4;
            $mag = 10 ** floor(log10($rawStep));
            $norm = $rawStep / $mag;
            $niceNorm = 10.0;
            foreach ([1.0, 2.0, 2.5, 5.0, 10.0] as $candidate) {
                if ($norm <= $candidate) {
                    $niceNorm = $candidate;
                    break;
                }
            }
            $yMax = max(4, (int) ceil($niceNorm * $mag * 4));
        }

        $left = 48.0;
        $right = 584.0;
        $top = 18.0;
        $bottom = 184.0;
        $plotW = $right - $left;
        $plotH = $bottom - $top;

        $ticks = [];
        for ($i = 0; $i <= 4; $i++) {
            $val = (int) round($yMax * $i / 4);
            $ticks[] = [
                'y'     => round($bottom - $plotH * $i / 4, 1),
                'label' => number_format($val),
            ];
        }

        $points = [];
        $humanCoords = [];
        $robotCoords = [];
        foreach ($chronological as $idx => $r) {
            $x = (1 === $n)
                ? round(($left + $right) / 2, 1)
                : round($left + $plotW * $idx / ($n - 1), 1);
            $cnt = (int) ($r['Count'] ?? 0);
            $hum = $noRobot ? $cnt : (int) ($r['NoRobot'] ?? 0);
            $rob = $noRobot ? 0 : (int) ($r['Robot'] ?? 0);
            $yHum = round($bottom - ($hum / $yMax) * $plotH, 1);
            $yRob = round($bottom - ($rob / $yMax) * $plotH, 1);
            $dateStr = (string) ($r['Name'] ?? '');
            $shortDate = strlen($dateStr) >= 10 ? substr($dateStr, 5) : $dateStr;

            $points[] = [
                'date'       => $dateStr,
                'short_date' => $shortDate,
                'x'          => $x,
                'y_human'    => $yHum,
                'y_robot'    => $yRob,
                'human'      => number_format($hum),
                'robot'      => number_format($rob),
                'total'      => number_format($cnt),
            ];
            $humanCoords[] = [$x, $yHum];
            $robotCoords[] = [$x, $yRob];
        }

        $humanLine = self::smoothSvgPath($humanCoords);
        $humanArea = '';
        if ('' !== $humanLine) {
            $firstX = $humanCoords[0][0];
            $lastX = $humanCoords[$n - 1][0];
            $humanArea = $humanLine . " L {$lastX} {$bottom} L {$firstX} {$bottom} Z";
        }
        $robotLine = (!$noRobot && $sumRobot > 0) ? self::smoothSvgPath($robotCoords) : '';

        // X 軸標籤最多取 6 個避免重疊
        $xLabels = [];
        if ($n <= 6) {
            foreach ($points as $pt) {
                $xLabels[] = ['x' => $pt['x'], 'label' => $pt['short_date']];
            }
        } else {
            $picked = [];
            for ($k = 0; $k < 6; $k++) {
                $idx = (int) round($k * ($n - 1) / 5);
                if (!isset($picked[$idx])) {
                    $picked[$idx] = true;
                    $xLabels[] = ['x' => $points[$idx]['x'], 'label' => $points[$idx]['short_date']];
                }
            }
        }

        return [
            'has_data'       => true,
            'no_robot'       => $noRobot,
            'has_robot_line' => '' !== $robotLine,
            'bottom'         => $bottom,
            'left'           => $left,
            'right'          => $right,
            'summary'        => [
                'human' => number_format($sumHuman),
                'robot' => number_format($sumRobot),
                'max'   => number_format($maxTotal),
                'avg'   => number_format($avgDay),
                'days'  => $n,
            ],
            'ticks'          => $ticks,
            'x_labels'       => $xLabels,
            'points'         => $points,
            'human_line'     => $humanLine,
            'human_area'     => $humanArea,
            'robot_line'     => $robotLine,
            'table_rows'     => $rows,
        ];
    }

    // 水平切線三次貝茲曲線：平滑且保證不超出上下界
    private static function smoothSvgPath(array $coords): string
    {
        $n = count($coords);
        if ($n < 2) {
            return '';
        }
        $d = 'M ' . $coords[0][0] . ' ' . $coords[0][1];
        for ($i = 1; $i < $n; $i++) {
            [$x0, $y0] = $coords[$i - 1];
            [$x1, $y1] = $coords[$i];
            $mx = round(($x0 + $x1) / 2, 1);
            $d .= " C {$mx} {$y0}, {$mx} {$y1}, {$x1} {$y1}";
        }
        return $d;
    }
}
