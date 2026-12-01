<?php
use XoopsModules\Logcounterx\Update;

if (!class_exists('XoopsModules\Logcounterx\Update')) {
    require XOOPS_ROOT_PATH . '/modules/logcounterx/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}

function xoops_module_install_logcounterx($module)
{
    return Update::install($module);
}
