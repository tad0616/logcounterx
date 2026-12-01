<{* 計數器區塊：style 已於 Counter::blockData() 跳脫 *}>
<table>
    <{foreach $block.counts as $count}>
        <{if $count.count}>
            <tr>
                <td nowrap="nowrap"><{$count.title}></td>
                <td align="right" nowrap="nowrap">
                    <{if $block.use_char}>
                        <span style="<{$block.style}>"><{$count.count}></span>
                    <{else}>
                        <{foreach $count.digits as $digit}><img src="<{$xoops_url}>/modules/logcounterx/images/<{$block.imagedir}><{$digit}>.gif" alt="<{$digit}>" <{$block.imageattr}>><{/foreach}>
                    <{/if}>
                </td>
            </tr>
        <{/if}>
    <{/foreach}>
</table>
