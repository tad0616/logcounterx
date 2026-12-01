<?php
include_once '../../../include/cp_header.php';

//	CSRF：本模組自寫表單的頁面，POST 一律驗 XOOPS token（區塊管理頁另用 GTicket，不在此列）
$lcxTokenPages = array('genadm.php', 'repadm.php', 'logadm.php', 'imgslct.php', 'main.php');
if (($_SERVER['REQUEST_METHOD'] === 'POST') && in_array(basename($_SERVER['SCRIPT_NAME']), $lcxTokenPages, true)
	&& !$GLOBALS['xoopsSecurity']->check()) {
	redirect_header(basename($_SERVER['SCRIPT_NAME']), 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
}

if (file_exists("../language/{$xoopsConfig['language']}/modinfo.php")) {
	include_once "../language/{$xoopsConfig['language']}/modinfo.php";
} else {
	include_once "../language/english/modinfo.php";
}

if (!class_exists('XoopsModules\Logcounterx\Config')) {
	require XOOPS_ROOT_PATH . '/modules/logcounterx/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tadtools\Utility')) {
	require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}

$CONF = XoopsModules\Logcounterx\Config::all();
$cnt = XoopsModules\Logcounterx\Counter::total();
XoopsModules\Logcounterx\Tools::clearBlockCache();

xoops_cp_header();

if (is_object($xoopsModule)) {
	$MyModVer = $xoopsModule->getInfo('version');
	$MyModName = $xoopsModule->getVar('name');
}

//	Display Header Menu
print	'<h4><a href="./">'.$MyModName._LCX_ADM_CONFIG.'</a> &nbsp;(LogCounterX ver.'.$MyModVer.')</h4>';
print	'<span style="float:right; margin-bottom:16px;">&nbsp;|&nbsp;';
include './menu.php';
foreach ($adminmenu as $eachmenu) {
	print '<a href="'.XOOPS_URL.'/modules/logcounterx/'.$eachmenu['link'].'">'.$eachmenu['title'].'</a>&nbsp;|&nbsp;';
}
print	'</span><br /><br />';
