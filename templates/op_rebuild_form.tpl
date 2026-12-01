<h3><{$smarty.const._LCX_ADM_REBUILD}></h3>
<p><{$smarty.const._LCX_ADM_REBUILD_DESC}></p>
<form action="rebuild.php" method="post">
    <input type="hidden" name="op" value="start">
    <{$token_form}>
    <button type="submit" class="btn btn-primary"><{$smarty.const._LCX_ADM_REBUILD_START}></button>
</form>
