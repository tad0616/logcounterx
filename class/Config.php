<?php

namespace XoopsModules\Logcounterx;

use Xmf\Request;
use XoopsModules\Tadtools\Utility;

/**
 * 模組設定：存於 logcounterx_cfg（cfgname / cfgvalue 鍵值列）。
 * IGNORE_HOST、IGNORE_REFERER 可有多列，其餘鍵各一列。
 */
class Config
{
    public const DEFAULTS = [
        'IGNORE_HOST'       => '127.0.0.1',
        'IGNORE_REFERER'    => 'Irregular Expression',
        'REP_R2'            => '0',
        'REP_QW'            => '0',
        'REP_OS'            => '1',
        'REP_BR'            => '1',
        'REP_RC'            => '1',
        'REP_DR'            => '2',
        'REP_WD'            => '0',
        'REP_TM'            => '0',
        'REP_UN'            => '2',
        'REP_HN'            => '2',
        'REP_RF'            => '2',
        'REP_PI'            => '3',
        'REP_LINK'          => '1',
        'REP_ROBOT'         => '0',
        'REP_ROWLIMIT_ADM'  => '50',
        'REP_ROWLIMIT_USR'  => '30',
        'REP_ROWLIMIT'      => '30',
        'SHOW_DAY'          => '1',
        'SHOW_YESTERDAY'    => '1',
        'SHOW_WEEK'         => '0',
        'SHOW_MONTH'        => '0',
        'SHOW_AVE'          => '0',
        'IP_INTERVAL'       => '600',
        'LOG_LIMIT'         => '3000',
        'TIME_OFFSET'       => '0',
        'USE_GET_HOST'      => '0',
        'NO_ROBOT_COUNT'    => '0',
        'NO_HOST_COUNT'     => '0',
        'USE_IMGORCHR'      => '0',
        'USE_CHR_STYLE'     => '',
        'COUNT_BLOCK_SETUP' => '0',
        'LAST_REPORT_RECID' => '0',
        'USER_COOKIE'       => '1',
        'MAX_WIDTH'         => '240',
        'IMG_DIR'           => '',
    ];

    // 報表各段的顯示權限鍵
    public const REPORT_KEYS = ['REP_R2', 'REP_QW', 'REP_OS', 'REP_BR', 'REP_RC', 'REP_DR', 'REP_WD', 'REP_TM', 'REP_HN', 'REP_UN', 'REP_RF', 'REP_PI', 'REP_LINK'];

    public const IGNORE_KEYS = ['IGNORE_HOST', 'IGNORE_REFERER'];

    // 後台各表單可存的整數鍵
    public const GENERAL_KEYS = ['SHOW_DAY', 'SHOW_YESTERDAY', 'SHOW_WEEK', 'SHOW_MONTH', 'SHOW_AVE', 'MAX_WIDTH', 'IP_INTERVAL', 'LOG_LIMIT'];
    public const LOG_KEYS = ['NO_ROBOT_COUNT', 'NO_HOST_COUNT', 'USE_GET_HOST'];
    public const ROWLIMIT_KEYS = ['REP_ROWLIMIT', 'REP_ROWLIMIT_USR', 'REP_ROWLIMIT_ADM'];

    // 依 POST 存整數設定：只寫有送出且值有變的鍵
    public static function saveInts(array $keys): void
    {
        $conf = self::all();
        foreach ($keys as $key) {
            if (!Request::hasVar($key, 'POST')) {
                continue;
            }
            $value = max(0, Request::getInt($key, 0, 'POST')); // 全部鍵皆非負：負的 LIMIT／IP_INTERVAL 會出錯
            if ((string) $value !== (string) ($conf[$key] ?? '')) {
                self::set($key, $value);
            }
        }
    }

    // 計數器圖檔目錄：images/ 下含 0～9.gif 的子目錄 => 共同尺寸屬性（各張尺寸不一時為 0）
    public static function imageDirs(): array
    {
        $base = XOOPS_ROOT_PATH . '/modules/logcounterx/images/';
        $dirs = [];
        foreach (glob($base . '*', GLOB_ONLYDIR) ?: [] as $path) {
            $name = basename($path);
            if (!self::validImageDir($name)) {
                continue;
            }
            $width = $height = 0;
            foreach (range(0, 9) as $i) {
                [$w, $h] = getimagesize("$path/$i.gif") ?: [0, 0];
                $width = (0 === $i || $w === $width) ? $w : -1;
                $height = (0 === $i || $h === $height) ? $h : -1;
            }
            $dirs[$name] = ['width' => max(0, $width), 'height' => max(0, $height)];
        }
        ksort($dirs);
        return $dirs;
    }

    // '' 代表 images/ 根目錄的預設圖檔
    public static function validImageDir(string $dir): bool
    {
        if ('' !== $dir && !preg_match('/^[a-zA-Z0-9_\-]+$/', $dir)) {
            return false;
        }
        $path = XOOPS_ROOT_PATH . '/modules/logcounterx/images/' . ('' === $dir ? '' : "$dir/");
        foreach (range(0, 9) as $i) {
            if (!is_file("$path$i.gif")) {
                return false;
            }
        }
        return true;
    }

    // 全部設定列 [[name, value], ...]（含多值的忽略清單）
    public static function rows(): array
    {
        global $xoopsDB;
        $sql = 'SELECT cfgname, cfgvalue FROM ' . Tools::table('cfg');
        $res = $xoopsDB->query($sql) or Utility::web_error($sql);
        $rows = [];
        while ($row = $xoopsDB->fetchRow($res)) {
            $rows[] = $row;
        }
        return $rows;
    }

    // 鍵 => 值；多值鍵取最後一列（判斷「是否設定」用）
    public static function all(): array
    {
        $conf = [];
        foreach (self::rows() as [$name, $value]) {
            $conf[$name] = $value;
        }
        return $conf;
    }

    public static function set(string $name, $value): void
    {
        global $xoopsDB;
        $sql = 'UPDATE ' . Tools::table('cfg') . " SET cfgvalue = '" . $xoopsDB->escape((string) $value) . "'"
            . " WHERE cfgname = '" . $xoopsDB->escape($name) . "'";
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
    }

    // 忽略清單 recid => 值
    public static function ignoreRows(string $name): array
    {
        global $xoopsDB;
        $sql = 'SELECT recid, cfgvalue FROM ' . Tools::table('cfg')
            . " WHERE (cfgname = '" . $xoopsDB->escape($name) . "') ORDER BY cfgvalue";
        $res = $xoopsDB->query($sql) or Utility::web_error($sql);
        $rows = [];
        while ($row = $xoopsDB->fetchRow($res)) {
            $rows[(int) $row[0]] = $row[1];
        }
        return $rows;
    }

    public static function addIgnore(string $name, string $value): void
    {
        global $xoopsDB;
        $value = mb_substr($value, 0, 254); // cfgvalue varchar(254)
        if (!in_array($name, self::IGNORE_KEYS, true) || '' === $value) {
            return;
        }
        if (in_array($value, self::ignoreRows($name), true)) {
            return;
        }
        $sql = 'INSERT INTO ' . Tools::table('cfg') . " (cfgname, cfgvalue) VALUES ('{$name}', '" . $xoopsDB->escape($value) . "')";
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
    }

    public static function deleteIgnore(string $name, int $recid): void
    {
        global $xoopsDB;
        if (!in_array($name, self::IGNORE_KEYS, true)) {
            return;
        }
        $sql = 'DELETE FROM ' . Tools::table('cfg') . " WHERE recid = {$recid} AND cfgname = '{$name}'";
        $xoopsDB->queryF($sql) or Utility::web_error($sql);
    }

    // 主機是否在忽略清單（清單值可含 SQL LIKE 萬用字元）
    public static function hostIgnored(string $host): bool
    {
        global $xoopsDB;
        $sql = 'SELECT cfgvalue FROM ' . Tools::table('cfg')
            . " WHERE (cfgname = 'IGNORE_HOST') AND ('" . $xoopsDB->escape($host) . "' LIKE cfgvalue)";
        $res = $xoopsDB->query($sql) or Utility::web_error($sql);
        return 0 != $xoopsDB->getRowsNum($res);
    }

    // 補上缺少的設定鍵，不覆蓋既有值；$withIgnore = false 時略過忽略清單（升級用）
    public static function fillDefaults(bool $withIgnore = true): void
    {
        global $xoopsDB;
        $conf = self::all();
        foreach (self::DEFAULTS as $name => $value) {
            if (isset($conf[$name]) || (!$withIgnore && in_array($name, self::IGNORE_KEYS, true))) {
                continue;
            }
            $sql = 'INSERT INTO ' . Tools::table('cfg') . " (cfgname, cfgvalue) VALUES ('{$name}', '{$value}')";
            $xoopsDB->queryF($sql) or Utility::web_error($sql);
        }
    }
}
