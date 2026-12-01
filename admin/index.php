<?php
use Xmf\Request;
use XoopsModules\Logcounterx\Log;
use XoopsModules\Tadtools\SweetAlert2;
use XoopsModules\Tadtools\Utility;

$GLOBALS['xoopsOption']['template_main'] = 'logcounterx_admin.tpl';
require_once __DIR__ . '/header.php';

$op = Request::getString('op');

// 寫入型 op 限 POST 並驗 token
$writeOps = ['delete_attack_log'];
if (in_array($op, $writeOps, true)) {
    if ('POST' !== Request::getMethod()) {
        redirect_header('index.php', 3, _NOPERM);
    }
    Utility::xoops_security_check();
}

switch ($op) {
    case 'delete_attack_log':
        Log::deleteAttackLog();
        header('location: index.php');
        exit;

    default:
        $op = 'index_list';
        $xoopsTpl->assign('attack_log', Log::attackLog());
        $sweet = new SweetAlert2();
        $sweet->setVar('method', 'post');
        $sweet->render('delete_attack_log', 'index.php', ['op' => 'delete_attack_log', 'XOOPS_TOKEN_REQUEST' => $GLOBALS['xoopsSecurity']->createToken()]);
        break;
}

require_once __DIR__ . '/footer.php';
