<?php

namespace XoopsModules\Logcounterx;

class Tools
{
    public const USER_GUEST  = 0;
    public const USER_MEMBER = 1;
    public const USER_ADMIN  = 2;

    // 報表權限層級：訪客 0／會員 1／管理員 2（對應 logcounterx_cfg 的 REP_* 值）
    public static function userLevel(): int
    {
        global $xoopsUser;
        if (!is_object($xoopsUser)) {
            return self::USER_GUEST;
        }
        return $xoopsUser->isAdmin() ? self::USER_ADMIN : self::USER_MEMBER;
    }

    public static function table(string $name): string
    {
        global $xoopsDB;
        return $xoopsDB->prefix('logcounterx_' . $name);
    }

    // 計數或設定變動後清掉本模組區塊的 Smarty 快取（區塊設了快取時間才有作用）
    public static function clearBlockCache(): void
    {
        if (!function_exists('xoops_template_clear_module_cache')) {
            return;
        }
        $module = xoops_getHandler('module')->getByDirname('logcounterx');
        if (is_object($module)) {
            xoops_template_clear_module_cache((int) $module->getVar('mid'));
        }
    }
}
