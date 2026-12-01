<?php
use Xmf\Request;
use XoopsModules\Logcounterx\Tools;

require_once dirname(__DIR__, 3) . '/include/cp_header.php';

xoops_loadLanguage('admin', 'logcounterx');
xoops_loadLanguage('modinfo', 'logcounterx');

if (!class_exists('XoopsModules\Logcounterx\Config')) {
    require XOOPS_ROOT_PATH . '/modules/logcounterx/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}

// 設定或計數變動後，計數器區塊快取要重建
if ('POST' === Request::getMethod()) {
    Tools::clearBlockCache();
}

xoops_cp_header();

$xoTheme->addStylesheet(XOOPS_URL . '/modules/tadtools/css/xoops_adm' . ($_SESSION['bootstrap'] ?? '') . '.css');
$xoTheme->addStylesheet(XOOPS_URL . '/modules/logcounterx/css/admin.css');
