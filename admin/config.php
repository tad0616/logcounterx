<?php
use Xmf\Request;
use XoopsModules\Logcounterx\Config;
use XoopsModules\Logcounterx\Counter;
use XoopsModules\Logcounterx\Log;
use XoopsModules\Logcounterx\Tools;
use XoopsModules\Tadtools\Utility;

$GLOBALS['xoopsOption']['template_main'] = 'logcounterx_admin.tpl';
require_once __DIR__ . '/header.php';

$op = Request::getString('op');

// 寫入型 op 限 POST 並驗 token
$writeOps = ['save_general', 'save_count', 'save_time_offset', 'save_log', 'save_robot', 'add_ignore_host', 'del_ignore_host',
    'add_ignore_referer', 'del_ignore_referer', 'save_report', 'save_image_mode', 'save_image_dir', 'save_char_style'];
if (in_array($op, $writeOps, true)) {
    if ('POST' !== Request::getMethod()) {
        redirect_header('config.php', 3, _NOPERM);
    }
    Utility::xoops_security_check();
}

switch ($op) {
    case 'save_general':
        Config::saveInts(Config::GENERAL_KEYS);
        Tools::clearBlockCache();
        header('location: config.php?op=general');
        exit;

    case 'save_count':
        Counter::setTotal(max(0, Request::getInt('count', 0, 'POST')));
        Tools::clearBlockCache();
        header('location: config.php?op=log');
        exit;

    case 'save_time_offset':
        $offset = Request::getInt('TIME_OFFSET', 0, 'POST');
        $changed = (int) (Config::all()['TIME_OFFSET'] ?? 0) !== $offset;
        if ($changed) {
            Config::set('TIME_OFFSET', $offset);
        }
        Counter::resetForTimeOffset($changed);
        Tools::clearBlockCache();
        header('location: config.php?op=log');
        exit;

    case 'save_log':
        Config::saveInts(Config::LOG_KEYS);
        header('location: config.php?op=log');
        exit;

    case 'save_robot':
        Config::set('REP_ROBOT', Request::getInt('REP_ROBOT', 0, 'POST'));
        Log::refreshIgnoreFlags();
        header('location: config.php?op=log');
        exit;

    case 'add_ignore_host':
    case 'add_ignore_referer':
        $name = ('add_ignore_host' === $op) ? 'IGNORE_HOST' : 'IGNORE_REFERER';
        Config::addIgnore($name, trim(Request::getString('value', '', 'POST')));
        Log::refreshIgnoreFlags();
        header('location: config.php?op=log');
        exit;

    case 'del_ignore_host':
    case 'del_ignore_referer':
        $name = ('del_ignore_host' === $op) ? 'IGNORE_HOST' : 'IGNORE_REFERER';
        foreach (Request::getArray('recid', [], 'POST') as $recid) {
            Config::deleteIgnore($name, (int) $recid);
        }
        Log::refreshIgnoreFlags();
        header('location: config.php?op=log');
        exit;

    case 'save_report':
        Config::saveInts(array_merge(Config::ROWLIMIT_KEYS, Config::REPORT_KEYS));
        header('location: config.php?op=report');
        exit;

    case 'save_image_mode':
        Config::set('USE_IMGORCHR', Request::getInt('USE_IMGORCHR', 0, 'POST') ? 1 : 0);
        Tools::clearBlockCache();
        header('location: config.php?op=image');
        exit;

    case 'save_image_dir':
        $dir = Request::getString('IMG_DIR', '', 'POST');
        if (Config::validImageDir($dir)) {
            Config::set('IMG_DIR', $dir);
        }
        Tools::clearBlockCache();
        header('location: config.php?op=image');
        exit;

    case 'save_char_style':
        Config::set('USE_CHR_STYLE', mb_substr(Request::getString('USE_CHR_STYLE', '', 'POST'), 0, 254));
        Tools::clearBlockCache();
        header('location: config.php?op=image');
        exit;

    case 'log':
        $op = 'config_log';
        $remoteHost = Request::getString('REMOTE_HOST', '', 'SERVER') ?: Request::getString('REMOTE_ADDR', '', 'SERVER');
        $offset = (int) (Config::all()['TIME_OFFSET'] ?? 0);
        $xoopsTpl->assign('total', Counter::total());
        $xoopsTpl->assign('log_count', Log::maxAccessCount());
        $xoopsTpl->assign('server_time', date('Y-m-d H:i:s'));
        $xoopsTpl->assign('offset_time', date('Y-m-d H:i:s', time() + $offset * 3600));
        $xoopsTpl->assign('log_keys', [
            'NO_ROBOT_COUNT' => [_LCX_ADM_NOROBCNT_NAME, _LCX_ADM_NOROBCNT_DESC],
            'NO_HOST_COUNT'  => [_LCX_ADM_NOHSTCNT_NAME, _LCX_ADM_NOHSTCNT_DESC],
            'USE_GET_HOST'   => [_LCX_ADM_GETHOST_NAME, _LCX_ADM_GETHOST_DESC],
        ]);
        $xoopsTpl->assign('remote_host', $remoteHost);
        $xoopsTpl->assign('remote_host_ignored', Config::hostIgnored($remoteHost));
        $xoopsTpl->assign('ignore_hosts', Config::ignoreRows('IGNORE_HOST'));
        $xoopsTpl->assign('ignore_referers', Config::ignoreRows('IGNORE_REFERER'));
        break;

    case 'report':
        $op = 'config_report';
        $xoopsTpl->assign('report_keys', [
            'REP_R2' => _LCX_ADM_BY_R2, 'REP_QW' => _LCX_ADM_BY_QW, 'REP_OS' => _LCX_ADM_BY_OS, 'REP_BR' => _LCX_ADM_BY_BR,
            'REP_RC' => _LCX_ADM_BY_RC, 'REP_DR' => _LCX_ADM_BY_DR, 'REP_WD' => _LCX_ADM_BY_WD, 'REP_TM' => _LCX_ADM_BY_TM,
            'REP_HN' => _LCX_ADM_BY_HN, 'REP_UN' => _LCX_ADM_BY_UN, 'REP_RF' => _LCX_ADM_BY_RF, 'REP_PI' => _LCX_ADM_BY_PI,
            'REP_LINK' => _LCX_ADM_REFLINK,
        ]);
        $xoopsTpl->assign('report_levels', [_LCX_ADM_GUEST, _LCX_ADM_USERS, _LCX_ADM_ADMIN, _LCX_ADM_NOONE]);
        break;

    case 'image':
        $op = 'config_image';
        $xoopsTpl->assign('image_dirs', Config::imageDirs());
        break;

    default:
        $op = 'config_general';
        $xoopsTpl->assign('general_keys', [
            'SHOW_DAY'       => [_LCX_ADM_DAY_NAME, _LCX_ADM_DAY_DESC, 'yesno'],
            'SHOW_YESTERDAY' => [_LCX_ADM_YDAY_NAME, _LCX_ADM_YDAY_DESC, 'yesno'],
            'SHOW_WEEK'      => [_LCX_ADM_WEEK_NAME, _LCX_ADM_WEEK_DESC, 'yesno'],
            'SHOW_MONTH'     => [_LCX_ADM_MONTH_NAME, _LCX_ADM_MONTH_DESC, 'yesno'],
            'SHOW_AVE'       => [_LCX_ADM_AVE_NAME, _LCX_ADM_AVE_DESC, 'yesno'],
            'MAX_WIDTH'      => [_LCX_ADM_MAXWIDTH_NAME, _LCX_ADM_MAXWIDTH_DESC, 'text'],
            'IP_INTERVAL'    => [_LCX_ADM_IPIT_NAME, _LCX_ADM_IPIT_DESC, 'text'],
            'LOG_LIMIT'      => [_LCX_ADM_LOGLIM_NAME, _LCX_ADM_LOGLIM_DESC, 'text'],
        ]);
        break;
}

$xoopsTpl->assign('conf', Config::all());
Utility::token_form();
require_once __DIR__ . '/footer.php';
