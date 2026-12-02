<?php
use Xmf\Request;
use XoopsModules\Logcounterx\Log;
use XoopsModules\Tadtools\Utility;

$GLOBALS['xoopsOption']['template_main'] = 'logcounterx_admin.tpl';
require_once __DIR__ . '/header.php';

$op = Request::getString('op');

// 啟動與每批續跑都改變資料：限 POST 並驗 token（續跑頁每批帶新 token）
if (in_array($op, ['start', 'step'], true)) {
    if ('POST' !== Request::getMethod()) {
        redirect_header('rebuild.php', 3, _NOPERM);
    }
    Utility::xoops_security_check();
}

switch ($op) {
    case 'start':
        [$min, $max, $total] = Log::range();
        if (0 === $total) {
            redirect_header('index.php', 3, _LCX_ADM_REBUILD_DONE);
        }
        Log::resetParsed();
        $op = 'rebuild_progress';
        $progress = ['page' => 0, 'min' => $min, 'rec' => $min, 'max' => $max, 'total' => $total];
        break;

    case 'step':
        $page = Request::getInt('page', 0, 'POST');
        $min = max(1, Request::getInt('min', 1, 'POST'));
        $rec = Request::getInt('rec', 0, 'POST');
        $max = Request::getInt('max', 0, 'POST');
        $total = Request::getInt('total', 0, 'POST');
        if ($rec <= 0 || $max <= 0 || $total <= 0) {
            redirect_header('rebuild.php', 3, _LCX_ADM_REBUILD_BADPARAM);
        }
        if (Log::rebuildStep($rec, $max)) {
            redirect_header('index.php', 1, _LCX_ADM_REBUILD_DONE);
        }
        $op = 'rebuild_progress';
        $progress = ['page' => $page + 1, 'min' => $min, 'rec' => $rec + Log::REBUILD_STEP, 'max' => $max, 'total' => $total];
        break;

    default:
        $op = 'rebuild_form';
        break;
}

if (isset($progress)) {
    // 依 recid 區間顯示：recid 有斷號時筆數與區間對不上
    $progress['from'] = $progress['rec'];
    $progress['to'] = min($progress['rec'] + Log::REBUILD_STEP - 1, $progress['max']);
    $span = max(1, $progress['max'] - $progress['min'] + 1);
    $done = max(0, $progress['from'] - $progress['min']);
    $progress['percent'] = max(1, min(100, (int) round($done * 100 / $span)));
    $xoopsTpl->assign('progress', $progress);
}
Utility::token_form();
require_once __DIR__ . '/footer.php';
