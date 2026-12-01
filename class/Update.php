<?php

namespace XoopsModules\Logcounterx;

use XoopsModules\Tadtools\Utility;

/**
 * 安裝、升級、移除。資料表結構沿用 3.0 版，升級不搬資料。
 */
class Update
{
    // 4.0 起移除的檔案：升級時一併刪掉站上殘留的舊檔，避免被直接存取
    public const OBSOLETE_FILES = [
        'admin/admin.php', 'admin/code_test.php', 'admin/db_check.php', 'admin/lcxblocksadmin.php',
        'admin/myblockform.php', 'admin/myblocksadmin.php', 'admin/myblocksadmin2.php', 'admin/mygroupperm.php',
        'admin/mygrouppermform.php', 'admin/setup_count_block.php', 'admin/default_conf.php',
        'admin/lcx_install.php', 'admin/lcx_update.php', 'admin/lcx_uninstall.php',
        'include/blocksadmin.inc.php', 'include/gtickets.php', 'include/onupdate.inc.php', 'include/updateblock.inc.php',
        'include/functions.php', 'include/query_word.php', 'images/admin/db_check.png',
        // 4.0 後台合併為 index / config / stats / rebuild
        'admin/admin_header.php', 'admin/admin_footer.php', 'admin/genadm.php', 'admin/logadm.php', 'admin/repadm.php',
        'admin/imgslct.php', 'admin/uaos.php', 'admin/qwords.php', 'admin/main.php', 'class/admin.php',
        'templates/logcounterx_adm_main.html',
    ];

    public const OBSOLETE_DIRS = ['language/tchinese'];

    public static function install(\XoopsModule $module): bool
    {
        try {
            self::exec('INSERT INTO ' . Tools::table('count') . " (ymd, cnt) VALUES ('" . Counter::TOTAL_YMD . "', 0)");
            for ($i = 0; $i < 24; $i++) {
                self::exec('INSERT INTO ' . Tools::table('hours') . " (hour, cnt) VALUES ('" . sprintf('%02d', $i) . "', 0)");
            }
            Config::fillDefaults();
            self::showCountBlockEverywhere((int) $module->getVar('mid'));
        } catch (\Exception $e) {
            $module->setErrors($e->getMessage());
            return false;
        }
        return true;
    }

    public static function update(\XoopsModule $module, $prevVersion): bool
    {
        global $xoopsDB;
        try {
            $prev = self::versionNumber($prevVersion);
            $count = Tools::table('count');
            $hours = Tools::table('hours');

            // 2.3／2.6 以前：總計列從 0001-01-01 改為 1111-11-11
            if ($prev < 260 && 0 == $xoopsDB->getRowsNum(self::select("SELECT cnt FROM $count WHERE ymd = '" . Counter::TOTAL_YMD . "'"))) {
                if (0 == $xoopsDB->getRowsNum(self::select("SELECT cnt FROM $count WHERE ymd = '0001-01-01'"))) {
                    self::exec("INSERT INTO $count (ymd, cnt) VALUES ('" . Counter::TOTAL_YMD . "', 0)");
                } else {
                    self::exec("UPDATE $count SET ymd = '" . Counter::TOTAL_YMD . "' WHERE ymd = '0001-01-01'");
                }
            }
            if ($prev < 260 && !self::tableExists($hours)) {
                self::exec("CREATE TABLE $hours (hour char(2) NOT NULL, cnt int unsigned NOT NULL default 0, PRIMARY KEY (hour)) ENGINE = MyISAM");
            }
            // 2.7 以前：加機器人計數欄
            foreach ([$count, $hours] as $table) {
                if (!self::columnExists($table, 'robot')) {
                    self::exec("ALTER TABLE $table ADD robot int unsigned NOT NULL default 0");
                }
            }

            // 小時表不足 24 列時，依記錄重建
            if (24 != $xoopsDB->getRowsNum(self::select("SELECT hour FROM $hours"))) {
                $perHour = [];
                $res = self::select('SELECT HOUR(acctime) AS H, COUNT(recid) FROM ' . Tools::table('log') . ' GROUP BY H');
                while ($row = $xoopsDB->fetchRow($res)) {
                    $perHour[(int) $row[0]] = (int) $row[1];
                }
                self::exec("DELETE FROM $hours");
                for ($i = 0; $i < 24; $i++) {
                    self::exec("INSERT INTO $hours (hour, cnt) VALUES ('" . sprintf('%02d', $i) . "', " . ($perHour[$i] ?? 0) . ')');
                }
            }

            $cfg = Tools::table('cfg');
            // 空值列在 3.0 版升級時會被刪掉重建，維持相同處理後補齊預設值
            self::exec("DELETE FROM $cfg WHERE cfgvalue = ''");
            Config::fillDefaults();

            self::removeObsoleteFiles();
            Tools::clearBlockCache();
        } catch (\Exception $e) {
            $module->setErrors($e->getMessage());
            return false;
        }
        return true;
    }

    public static function uninstall(): bool
    {
        $file = Log::attackLogFile();
        if (file_exists($file)) {
            unlink($file);
        }
        return true;
    }

    // 版本號轉成 3 位整數：275、'2.7.5'、'3.0.0-Stable' → 275、275、300
    public static function versionNumber($version): int
    {
        if (is_numeric($version) && false === strpos((string) $version, '.')) {
            return (int) $version;
        }
        if (preg_match('/^(\d+)\.(\d+)(?:\.(\d+))?/', (string) $version, $m)) {
            // 2.75 這類兩位小數視為 2.7.5
            if (!isset($m[3]) && 2 === strlen($m[2])) {
                return (int) $m[1] * 100 + (int) $m[2];
            }
            return (int) $m[1] * 100 + (int) $m[2] * 10 + (int) ($m[3] ?? 0);
        }
        return 0;
    }

    // 計數觸發區塊需在每一頁執行：設為顯示、置於左側、套用所有頁面、所有群組可見
    private static function showCountBlockEverywhere(int $mid): void
    {
        global $xoopsDB;
        include_once XOOPS_ROOT_PATH . '/class/xoopsblock.php';
        foreach (\XoopsBlock::getByModule($mid, true) as $block) {
            if ('count_up.php' !== $block->getVar('func_file')) {
                continue;
            }
            $bid = (int) $block->getVar('bid');
            self::exec('UPDATE ' . $xoopsDB->prefix('newblocks') . " SET visible = 1, bcachetime = 0, side = 0, weight = 0 WHERE (mid = $mid) AND (bid = $bid)");
            self::exec('DELETE FROM ' . $xoopsDB->prefix('block_module_link') . " WHERE block_id = $bid");
            self::exec('INSERT INTO ' . $xoopsDB->prefix('block_module_link') . " (block_id, module_id) VALUES ($bid, 0)");
            $perm = $xoopsDB->prefix('group_permission');
            foreach (xoops_getHandler('member')->getGroups() as $group) {
                $gid = (int) $group->getVar('groupid');
                $sql = "SELECT gperm_name FROM $perm WHERE (gperm_itemid = $bid) AND (gperm_modid = 1) AND (gperm_groupid = $gid)";
                if (0 == $xoopsDB->getRowsNum(self::select($sql))) {
                    self::exec("INSERT INTO $perm (gperm_groupid, gperm_itemid, gperm_modid, gperm_name) VALUES ($gid, $bid, 1, 'block_read')");
                }
            }
            break;
        }
    }

    private static function removeObsoleteFiles(): void
    {
        $base = XOOPS_ROOT_PATH . '/modules/logcounterx/';
        foreach (self::OBSOLETE_FILES as $file) {
            if (is_file($base . $file)) {
                unlink($base . $file);
            }
        }
        foreach (self::OBSOLETE_DIRS as $dir) {
            if (is_dir($base . $dir)) {
                foreach (glob($base . $dir . '/*') ?: [] as $f) {
                    is_file($f) && unlink($f);
                }
                @rmdir($base . $dir);
            }
        }
    }

    private static function tableExists(string $table): bool
    {
        global $xoopsDB;
        return 0 != $xoopsDB->getRowsNum(self::select("SHOW TABLES LIKE '" . $xoopsDB->escape($table) . "'"));
    }

    private static function columnExists(string $table, string $column): bool
    {
        global $xoopsDB;
        return 0 != $xoopsDB->getRowsNum(self::select("SHOW COLUMNS FROM $table LIKE '" . $xoopsDB->escape($column) . "'"));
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
