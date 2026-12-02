<div class="container-fluid lcx-adm mb-4">
    <{if $now_op|default:''}>
        <{include file="`$smarty.const.XOOPS_ROOT_PATH`/modules/logcounterx/templates/op_`$now_op`.tpl"}>
    <{/if}>
</div>
