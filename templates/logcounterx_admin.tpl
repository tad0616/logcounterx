<div class="container-fluid" style="margin-bottom: 30px;">
    <{if $now_op|default:''}>
        <{include file="`$smarty.const.XOOPS_ROOT_PATH`/modules/logcounterx/templates/op_`$now_op`.tpl"}>
    <{/if}>
</div>
