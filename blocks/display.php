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
    return Counter::blockData();
}
