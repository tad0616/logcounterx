<?php
use XoopsModules\Logcounterx\Report;
use XoopsModules\Logcounterx\Tools;

include_once '../../mainfile.php';
if (!class_exists('XoopsModules\Logcounterx\Report')) {
    require XOOPS_ROOT_PATH . '/modules/logcounterx/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}

$xoopsOption['template_main'] = 'logcounterx_index.tpl';
include XOOPS_ROOT_PATH . '/header.php';

if (isset($xoTheme) && is_object($xoTheme)) {
    $xoTheme->addStylesheet(XOOPS_URL . '/modules/logcounterx/css/module.css');
}

foreach (Report::build(Tools::userLevel()) as $name => $value) {
    $xoopsTpl->assign($name, $value);
}

include_once XOOPS_ROOT_PATH . '/footer.php';
