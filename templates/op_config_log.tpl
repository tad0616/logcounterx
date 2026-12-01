<h3><{$smarty.const._LCX_ADM_LOGCONF}></h3>
<table class="table table-bordered">
    <tr>
        <th style="width: 40%;"><{$smarty.const._LCX_ADM_RESETCOUNT_TITLE}><div class="small text-muted"><{$smarty.const._LCX_ADM_RESETCOUNT_DESC}></div></th>
        <td>
            <form action="config.php" method="post" class="form-inline">
                <input type="number" name="count" min="0" value="<{$total}>" style="width: 10em;">
                <input type="hidden" name="op" value="save_count">
                <{$token_form}>
                <button type="submit" class="btn btn-primary btn-sm"><{$smarty.const._SUBMIT}></button>
            </form>
            <{$log_count}> <{$smarty.const._LCX_ADM_LOGCOUNT_TITLE}>
        </td>
    </tr>
    <tr>
        <th><{$smarty.const._LCX_ADM_TIMEOFFSET_NAME}><div class="small text-muted"><{$smarty.const._LCX_ADM_TIMEOFFSET_DESC}></div></th>
        <td>
            <form action="config.php" method="post" class="form-inline">
                <input type="number" name="TIME_OFFSET" value="<{$conf.TIME_OFFSET|default:0|escape}>" min="-12" max="12" style="width: 6em;">
                <input type="hidden" name="op" value="save_time_offset">
                <{$token_form}>
                <button type="submit" class="btn btn-primary btn-sm"><{$smarty.const._SUBMIT}></button>
            </form>
            <{$smarty.const._LCX_ADM_TIMEOFFSET_SVTM}><{$server_time}><br>
            <{$smarty.const._LCX_ADM_TIMEOFFSET_ADTM}><{$offset_time}>
        </td>
    </tr>
</table>

<form action="config.php" method="post">
    <table class="table table-bordered">
        <{foreach $log_keys as $key => $item}>
            <tr>
                <th style="width: 40%;"><{$item.0}><div class="small text-muted"><{$item.1}></div></th>
                <td>
                    <label class="radio-inline form-check-inline"><input type="radio" name="<{$key}>" value="1" <{if $conf.$key|default:0}>checked<{/if}>> <{$smarty.const._YES}></label>
                    <label class="radio-inline form-check-inline"><input type="radio" name="<{$key}>" value="0" <{if !($conf.$key|default:0)}>checked<{/if}>> <{$smarty.const._NO}></label>
                </td>
            </tr>
        <{/foreach}>
    </table>
    <input type="hidden" name="op" value="save_log">
    <{$token_form}>
    <button type="submit" class="btn btn-primary"><{$smarty.const._SUBMIT}></button>
</form>

<table class="table table-bordered" style="margin-top: 1em;">
    <tr>
        <th style="width: 40%;"><{$smarty.const._LCX_ADM_REPORTING_TITLE}><div class="small text-muted"><{$smarty.const._LCX_ADM_REPORTING_DESC}></div></th>
        <td>
            <form action="config.php" method="post">
                <label class="radio-inline form-check-inline"><input type="radio" name="REP_ROBOT" value="0" <{if ($conf.REP_ROBOT|default:0) == 0}>checked<{/if}>> <{$smarty.const._LCX_ADM_REPORTING_ALL}></label>
                <label class="radio-inline form-check-inline"><input type="radio" name="REP_ROBOT" value="1" <{if ($conf.REP_ROBOT|default:0) == 1}>checked<{/if}>> <{$smarty.const._LCX_ADM_REPORTING_WORBT}></label>
                <label class="radio-inline form-check-inline"><input type="radio" name="REP_ROBOT" value="2" <{if ($conf.REP_ROBOT|default:0) == 2}>checked<{/if}>> <{$smarty.const._LCX_ADM_REPORTING_ROBOT}></label>
                <input type="hidden" name="op" value="save_robot">
                <{$token_form}>
                <button type="submit" class="btn btn-primary btn-sm"><{$smarty.const._SUBMIT}></button>
            </form>
        </td>
    </tr>
    <tr>
        <th><{$smarty.const._LCX_ADM_ADDIP_TITLE}><div class="small text-muted"><{$smarty.const._LCX_ADM_ADDIP_DESC}></div></th>
        <td>
            <form action="config.php" method="post" class="form-inline">
                <input type="text" name="value" maxlength="254" class="form-control" style="width: 24em;">
                <input type="hidden" name="op" value="add_ignore_host">
                <{$token_form}>
                <button type="submit" class="btn btn-primary btn-sm"><{$smarty.const._ADD}></button>
            </form>
        </td>
    </tr>
    <tr>
        <th><{$smarty.const._LCX_ADM_YOURHOST_TITLE}></th>
        <td>
            <{$remote_host|escape}>
            <{if !$remote_host_ignored}>
                <form action="config.php" method="post" style="display: inline;">
                    <input type="hidden" name="value" value="<{$remote_host|escape}>">
                    <input type="hidden" name="op" value="add_ignore_host">
                    <{$token_form}>
                    <button type="submit" class="btn btn-secondary btn-default btn-sm"><{$smarty.const._LCX_ADM_YOURHOST_ADD}></button>
                </form>
            <{/if}>
        </td>
    </tr>
    <{if $ignore_hosts}>
        <tr>
            <th><{$smarty.const._LCX_ADM_DELETEIP_TITLE}><div class="small text-muted"><{$smarty.const._LCX_ADM_DELETEIP_DESC}></div></th>
            <td>
                <form action="config.php" method="post">
                    <{foreach $ignore_hosts as $recid => $value}>
                        <label style="display: block;"><input type="checkbox" name="recid[]" value="<{$recid}>"> <{$value|escape}></label>
                    <{/foreach}>
                    <input type="hidden" name="op" value="del_ignore_host">
                    <{$token_form}>
                    <button type="submit" class="btn btn-danger btn-sm"><{$smarty.const._DELETE}></button>
                </form>
            </td>
        </tr>
    <{/if}>
    <tr>
        <th><{$smarty.const._LCX_ADM_ADDREF_TITLE}><div class="small text-muted"><{$smarty.const._LCX_ADM_ADDREF_DESC}></div></th>
        <td>
            <form action="config.php" method="post" class="form-inline">
                <input type="text" name="value" maxlength="254" class="form-control" style="width: 24em;">
                <input type="hidden" name="op" value="add_ignore_referer">
                <{$token_form}>
                <button type="submit" class="btn btn-primary btn-sm"><{$smarty.const._ADD}></button>
            </form>
        </td>
    </tr>
    <{if $ignore_referers}>
        <tr>
            <th><{$smarty.const._LCX_ADM_DELETEREF_TITLE}><div class="small text-muted"><{$smarty.const._LCX_ADM_DELETEREF_DESC}></div></th>
            <td>
                <form action="config.php" method="post">
                    <{foreach $ignore_referers as $recid => $value}>
                        <label style="display: block;"><input type="checkbox" name="recid[]" value="<{$recid}>"> <{$value|escape}></label>
                    <{/foreach}>
                    <input type="hidden" name="op" value="del_ignore_referer">
                    <{$token_form}>
                    <button type="submit" class="btn btn-danger btn-sm"><{$smarty.const._DELETE}></button>
                </form>
            </td>
        </tr>
    <{/if}>
</table>
