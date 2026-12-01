<?php
use XoopsModules\Logcounterx\Counter;

if (!defined('XOOPS_ROOT_PATH')) {
    exit();
}

// 計數器區塊：今日、昨日、本週、本月、總計、日平均
function b_logcounterx_show_counter($options)
{
    if (!class_exists('XoopsModules\Logcounterx\Counter')) {
        require XOOPS_ROOT_PATH . '/modules/logcounterx/preloads/autoloader.php';
    }
    if (!class_exists('XoopsModules\Tadtools\Utility')) {
        require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
    }
    // 區塊出錯只記警告、不顯示，不讓整頁失敗（同 Counter::hit()）
    try {
        return Counter::blockData();
    } catch (\Throwable $e) {
        trigger_error('logcounterx: ' . $e->getMessage(), E_USER_WARNING);
        return false;
    }
}
