<h3><{$smarty.const._LCX_ADM_BROS_NAME}></h3>
<table class="table table-sm table-striped">
    <thead>
        <tr>
            <th class="text-right text-end"><{$smarty.const._LCX_ADM_STAT_COUNT}></th>
            <th><{$smarty.const._LCX_ADM_STAT_LATEST}></th>
            <th><{$smarty.const._LCX_ADM_STAT_UA}></th>
            <th><{$smarty.const._LCX_ADM_STAT_BROWSER}></th>
            <th><{$smarty.const._LCX_ADM_STAT_OS}></th>
        </tr>
    </thead>
    <tbody>
        <{foreach $agents as $d}>
            <tr>
                <td class="text-right text-end"><{$d.cnt}></td>
                <td class="small" style="white-space: nowrap;"><{$d.last|escape}></td>
                <td<{if $d.agent == 'unknown' && $d.os == 'unknown'}> class="text-danger"<{/if}>><{$d.user_agent|escape}></td>
                <td<{if $d.robot}> class="text-warning"<{elseif $d.agent == 'undefined'}> class="text-danger"<{/if}>><{$d.agent|escape}></td>
                <td<{if $d.os == 'undefined'}> class="text-danger"<{/if}>><{$d.os|escape}></td>
            </tr>
        <{/foreach}>
    </tbody>
</table>
