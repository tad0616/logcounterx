<?php
$adminmenu = [];

$adminmenu[] = ['title' => _MI_TAD_ADMIN_HOME, 'link' => 'admin/index.php', 'desc' => _MI_TAD_ADMIN_HOME_DESC, 'icon' => 'images/admin/home.png'];
$adminmenu[] = ['title' => _LCX_MI_GENCONF, 'link' => 'admin/config.php?op=general', 'desc' => _LCX_MI_GENCONF, 'icon' => 'images/admin/genadm.png'];
$adminmenu[] = ['title' => _LCX_MI_LOGCONF, 'link' => 'admin/config.php?op=log', 'desc' => _LCX_MI_LOGCONF, 'icon' => 'images/admin/logadm.png'];
$adminmenu[] = ['title' => _LCX_MI_REPCONF, 'link' => 'admin/config.php?op=report', 'desc' => _LCX_MI_REPCONF, 'icon' => 'images/admin/repadm.png'];
$adminmenu[] = ['title' => _LCX_MI_IMGSLCT, 'link' => 'admin/config.php?op=image', 'desc' => _LCX_MI_IMGSLCT, 'icon' => 'images/admin/imgslct.png'];
$adminmenu[] = ['title' => _LCX_MI_REBUILD, 'link' => 'admin/rebuild.php', 'desc' => _LCX_MI_REBUILD, 'icon' => 'images/admin/rebuild.png'];
$adminmenu[] = ['title' => _LCX_MI_BROSERLIST, 'link' => 'admin/stats.php?op=browser', 'desc' => _LCX_MI_BROSERLIST, 'icon' => 'images/admin/uaos.png'];
$adminmenu[] = ['title' => _LCX_MI_QWORDSLIST, 'link' => 'admin/stats.php?op=qwords', 'desc' => _LCX_MI_QWORDSLIST, 'icon' => 'images/admin/qwords.png'];
$adminmenu[] = ['title' => _MI_TAD_ADMIN_ABOUT, 'link' => 'admin/about.php', 'desc' => _MI_TAD_ADMIN_ABOUT_DESC, 'icon' => 'images/admin/about.png'];
