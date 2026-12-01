<table class="table table-bordered">
    <tr><th><a href="config.php?op=general"><{$smarty.const._LCX_ADM_GENCONF}></a></th><td><{$smarty.const._LCX_ADM_GENCONF_DESC}></td></tr>
    <tr><th><a href="config.php?op=log"><{$smarty.const._LCX_ADM_LOGCONF}></a></th><td><{$smarty.const._LCX_ADM_LOGCONF_DESC}></td></tr>
    <tr><th><a href="config.php?op=report"><{$smarty.const._LCX_ADM_REPCONF}></a></th><td><{$smarty.const._LCX_ADM_REPCONF_DESC}></td></tr>
    <tr><th><a href="config.php?op=image"><{$smarty.const._LCX_ADM_IMGSLCT}></a></th><td><{$smarty.const._LCX_ADM_IMGSLCT_DESC}></td></tr>
    <tr><th><a href="rebuild.php"><{$smarty.const._LCX_ADM_REBUILD}></a></th><td><{$smarty.const._LCX_ADM_REBUILD_DESC}></td></tr>
    <tr><th><a href="stats.php?op=browser"><{$smarty.const._LCX_ADM_BROS_NAME}></a></th><td><{$smarty.const._LCX_ADM_BROS_DESC}></td></tr>
    <tr><th><a href="stats.php?op=qwords"><{$smarty.const._LCX_ADM_QWORDS_NAME}></a></th><td><{$smarty.const._LCX_ADM_QWORDS_DESC}></td></tr>
</table>

<{if $attack_log}>
    <h3><{$smarty.const._LCX_ADM_ATTACK_TITLE}></h3>
    <table class="table table-sm table-striped">
        <thead>
            <tr>
                <th><{$smarty.const._LCX_ADM_ATTACK_TIME}></th>
                <th><{$smarty.const._LCX_ADM_ATTACK_REFERER}></th>
                <th><{$smarty.const._LCX_ADM_ATTACK_HOST}></th>
                <th><{$smarty.const._LCX_ADM_ATTACK_REQUEST}></th>
            </tr>
        </thead>
        <tbody>
            <{foreach $attack_log as $row}>
                <tr>
                    <td><{$row.0|escape}></td>
                    <td><{$row.1|escape}></td>
                    <td><{$row.2|escape}></td>
                    <td><{$row.3|escape}></td>
                </tr>
            <{/foreach}>
        </tbody>
    </table>
    <button type="button" class="btn btn-danger btn-sm" onclick="delete_attack_log()"><{$smarty.const._LCX_ADM_ATTACK_DELETE}></button>
<{/if}>
