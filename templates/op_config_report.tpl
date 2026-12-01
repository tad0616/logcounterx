<h3><{$smarty.const._LCX_ADM_REPCONF}></h3>
<form action="config.php" method="post">
    <table class="table table-bordered">
        <tr>
            <th style="width: 30%;"><{$smarty.const._LCX_ADM_ROWLIMIT}></th>
            <td>
                <{$smarty.const._LCX_ADM_FOR_GUEST}> <input type="number" min="0" name="REP_ROWLIMIT" value="<{$conf.REP_ROWLIMIT|default:''|escape}>" style="width: 6em;">
                <{$smarty.const._LCX_ADM_FOR_USERS}> <input type="number" min="0" name="REP_ROWLIMIT_USR" value="<{$conf.REP_ROWLIMIT_USR|default:''|escape}>" style="width: 6em;">
                <{$smarty.const._LCX_ADM_FOR_ADMIN}> <input type="number" min="0" name="REP_ROWLIMIT_ADM" value="<{$conf.REP_ROWLIMIT_ADM|default:''|escape}>" style="width: 6em;">
            </td>
        </tr>
        <{foreach $report_keys as $key => $title}>
            <tr>
                <th><{$title}></th>
                <td>
                    <{foreach $report_levels as $level => $label}>
                        <label class="radio-inline form-check-inline"><input type="radio" name="<{$key}>" value="<{$level}>" <{if ($conf.$key|default:'') == $level}>checked<{/if}>> <{$label}></label>
                    <{/foreach}>
                </td>
            </tr>
        <{/foreach}>
    </table>
    <input type="hidden" name="op" value="save_report">
    <{$token_form}>
    <button type="submit" class="btn btn-primary"><{$smarty.const._SUBMIT}></button>
</form>
