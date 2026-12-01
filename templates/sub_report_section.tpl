<{* 報表一段。參數（皆必傳）：section（Title／Data，資料已於 Report 跳脫；null 表示不顯示）、kind = bar｜robot｜list｜path、link、percent、note *}>
<{if $section && $section.Title}>
<table width="100%">
    <tr><th colspan="2" nowrap="nowrap"><{$section.Title}><{$note}></th></tr>
    <{foreach $section.Data as $rec}>
        <tr>
            <td class="head" nowrap="nowrap">
                <{if $kind == 'path'}>
                    <span title="<{$rec.Name}>"><{$rec.ShortName}></span>
                <{elseif $link && $rec.Link}>
                    <a href="<{$rec.Link}>" title="<{$rec.Name}>" target="_blank" rel="noopener"><{if $kind == 'list'}><{$rec.ShortName}><{else}><{$rec.Name}><{/if}></a>
                <{elseif $kind == 'list'}>
                    <{$rec.ShortName}>
                <{else}>
                    <{$rec.Name}>
                <{/if}>
            </td>
            <td class="<{if $rec@index is even}>even<{else}>odd<{/if}>"<{if $kind == 'list' || $kind == 'path'}> align="right"<{/if}>>
                <{if $kind == 'robot' && !($cfg.NO_ROBOT_COUNT|default:false)}>
                    <img src="<{$xoops_url}>/modules/logcounterx/images/bar.gif" width="<{$rec.NoRobotWidth}>" style="height:6px; margin-right:0;" alt="<{$rec.NoRobot}>"><img src="<{$xoops_url}>/modules/logcounterx/images/bar2.gif" width="<{$rec.RobotWidth}>" style="height:6px; margin-left:0; margin-right:0;" alt="Robot : <{$rec.Robot}>">
                <{elseif $kind != 'list' && $kind != 'path'}>
                    <img src="<{$xoops_url}>/modules/logcounterx/images/bar.gif" width="<{$rec.Width|default:0}>" style="height:6px;" alt="<{$rec.Name}>">
                <{/if}>
                &nbsp;<{$rec.FormattedCount}><{if $percent}>&nbsp;(<{$rec.Percent}>%)<{/if}>
            </td>
        </tr>
    <{/foreach}>
</table>
<br>
<{/if}>
