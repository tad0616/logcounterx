<?php
use Xmf\Module\Admin;

require_once __DIR__ . '/header.php';

$op = 'about';
$adminObject = Admin::getInstance();
$adminObject->displayNavigation(basename(__FILE__));
$adminObject->displayAbout(false);

require_once __DIR__ . '/footer.php';
