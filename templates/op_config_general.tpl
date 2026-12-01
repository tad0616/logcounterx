<h3><{$smarty.const._LCX_ADM_GENCONF}></h3>
<form action="config.php" method="post">
    <table class="table table-bordered">
        <{foreach $general_keys as $key => $item}>
            <tr>
                <th style="width: 40%;"><{$item.0}><div class="small text-muted"><{$item.1}></div></th>
                <td>
                    <{if $item.2 == 'yesno'}>
                        <label class="radio-inline form-check-inline"><input type="radio" name="<{$key}>" value="1" <{if $conf.$key|default:0}>checked<{/if}>> <{$smarty.const._YES}></label>
                        <label class="radio-inline form-check-inline"><input type="radio" name="<{$key}>" value="0" <{if !($conf.$key|default:0)}>checked<{/if}>> <{$smarty.const._NO}></label>
                    <{else}>
                        <input type="number" min="0" name="<{$key}>" value="<{$conf.$key|default:''|escape}>" class="form-control" style="width: 10em;">
                    <{/if}>
                </td>
            </tr>
        <{/foreach}>
    </table>
    <input type="hidden" name="op" value="save_general">
    <{$token_form}>
    <button type="submit" class="btn btn-primary"><{$smarty.const._SUBMIT}></button>
</form>
