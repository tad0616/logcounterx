<?php
use XoopsModules\Logcounterx\Report;

include_once "admin_header.php";

if (!defined('_CHARSET')) { define('_CHARSET', 'EUC-JP'); }

print '
<table class="outer" cellSpacing="1" width="100%">
<tr><th colspan="5">'._LCX_ADM_QWORDS_NAME.'</th></tr>
';

$words = Report::queryWords();
$qword = $words['words'];
$qlong = $words['long'];

print '<tr class="head"><td>Count</td><td>Word';
$PNum = 0;
$C = ' class="even"';
foreach ($qword as $key => $val) {
	if ($PNum != $val) {
		print '</td></tr><tr'.$C.'><td align="right">'.$val.'</td><td>';
		$PNum = $val;
		$cnt = 0;
		$C = (($C == ' class="even"') ? ' class="odd"' : ' class="even"');
	} else {
		print ', ';
		if ($cnt++ > 6) { print '<br />'; $cnt = 0; }
	}
	print htmlspecialchars($key, ENT_QUOTES);
}
print '</td></tr>';

print '<tr class="head"><td>Count</td><td>Long Text';
$PNum = 0;
$C = ' class="even"';
foreach ($qlong as $key => $val) {
	if ($PNum != $val) {
		print '</td></tr><tr'.$C.'><td align="right">'.$val.'</td><td>';
		$PNum = $val;
		$C = (($C == ' class="even"') ? ' class="odd"' : ' class="even"');
	} else { print '<br />'; }
	print htmlspecialchars($key, ENT_QUOTES);
}
print '</td></tr>';

print '</table>';

include_once "admin_footer.php";
?>