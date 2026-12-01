<?php
use Xmf\Request;
use XoopsModules\Logcounterx\Report;

$GLOBALS['xoopsOption']['template_main'] = 'logcounterx_admin.tpl';
require_once __DIR__ . '/header.php';

$op = Request::getString('op');

switch ($op) {
    case 'qwords':
        $op = 'stats_qwords';
        $xoopsTpl->assign('qwords', Report::queryWords());
        break;

    default:
        $op = 'stats_browser';
        $xoopsTpl->assign('agents', Report::userAgents());
        break;
}

require_once __DIR__ . '/footer.php';
