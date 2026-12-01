<h3><{$smarty.const._LCX_ADM_REBUILD}></h3>
<p><{$smarty.const._LCX_ADM_REBUILD_PROGRESS}> (<{$progress.from}> - <{$progress.to}> / <{$progress.total}>)</p>
<form action="rebuild.php" method="post" id="lcx-rebuild-step">
    <input type="hidden" name="op" value="step">
    <input type="hidden" name="page" value="<{$progress.page}>">
    <input type="hidden" name="rec" value="<{$progress.rec}>">
    <input type="hidden" name="max" value="<{$progress.max}>">
    <input type="hidden" name="total" value="<{$progress.total}>">
    <{$token_form}>
    <noscript><button type="submit" class="btn btn-primary"><{$smarty.const._LCX_ADM_REBUILD_NEXT}></button></noscript>
</form>
<script>document.getElementById('lcx-rebuild-step').submit();</script>
