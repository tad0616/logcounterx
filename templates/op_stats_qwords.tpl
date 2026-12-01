<h3><{$smarty.const._LCX_ADM_QWORDS_NAME}></h3>
<table class="table table-sm table-striped">
    <thead>
        <tr><th class="text-right text-end" style="width: 6em;"><{$smarty.const._LCX_ADM_STAT_COUNT}></th><th><{$smarty.const._LCX_ADM_STAT_WORD}></th></tr>
    </thead>
    <tbody>
        <{foreach $qwords.words as $g}>
            <tr>
                <td class="text-right text-end"><{$g.count}></td>
                <td><{foreach $g.words as $w}><{if !$w@first}>, <{/if}><{$w|escape}><{/foreach}></td>
            </tr>
        <{/foreach}>
    </tbody>
    <thead>
        <tr><th class="text-right text-end"><{$smarty.const._LCX_ADM_STAT_COUNT}></th><th><{$smarty.const._LCX_ADM_STAT_LONG}></th></tr>
    </thead>
    <tbody>
        <{foreach $qwords.long as $g}>
            <tr>
                <td class="text-right text-end"><{$g.count}></td>
                <td><{foreach $g.words as $w}><{if !$w@first}><br><{/if}><{$w|escape}><{/foreach}></td>
            </tr>
        <{/foreach}>
    </tbody>
</table>
