<?php
use XoopsModules\Logcounterx\Counter;

if (!defined('XOOPS_ROOT_PATH')) {
    exit();
}

// 計數觸發區塊：每頁執行一次，不輸出內容
function b_logcounterx_inc_counter()
{
    if (!class_exists('XoopsModules\Logcounterx\Counter')) {
        require XOOPS_ROOT_PATH . '/modules/logcounterx/preloads/autoloader.php';
    }
    if (!class_exists('XoopsModules\Tadtools\Utility')) {
        require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
    }
    return Counter::hit();
}
