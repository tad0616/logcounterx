<h4><{$smarty.const._LCX_TOTAL}> &lt;<{$xoops_url}>&gt;</h4>
<{$smarty.const._LCX_VALID}> : <{$log_count|default:''}> (<{$strtday|default:''}> -&gt; <{$lastday|default:''}>)<br>

<{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" section=$ref_short kind='bar' link=true percent=false note=''}>
<{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" section=$qword kind='bar' link=false percent=false note=''}>
<{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" section=$os kind='bar' link=false percent=false note=''}>
<{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" section=$browser kind='bar' link=false percent=false note=''}>
<{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" section=$recent kind='robot' link=false percent=false note=''}>
<{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" section=$record kind='robot' link=false percent=false note=''}>
<{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" section=$weekday kind='bar' percent=true link=false note=''}>
<{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" section=$hours kind='robot' percent=true link=false note=''}>
<{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" section=$host kind='bar' link=false percent=false note=''}>
<{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" section=$uname kind='bar' link=false percent=false note=''}>
<{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" section=$referer kind='list' link=true percent=false note=''}>
<{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" section=$referer2 kind='list' link=true note=$smarty.const._LCX_EXCEPT_SE percent=false}>
<{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" section=$pathinfo kind='path' link=false percent=false note=''}>

<div style="font-size:xx-small; text-align:center;"><a href="http://xoops.taquino.net/" target="_blank" rel="noopener">LogCounterX by Taq</a></div>
