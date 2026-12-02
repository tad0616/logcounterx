<h3 class="mb-3"><i class="fa-solid fa-arrows-rotate me-2 text-primary" aria-hidden="true"></i><{$smarty.const._LCX_ADM_REBUILD}></h3>

<div class="card">
    <div class="card-body">
        <p class="mb-2 fw-medium"><{$smarty.const._LCX_ADM_REBUILD_PROGRESS}></p>
        <div class="progress mb-2" style="height: 1.25rem;" role="progressbar" aria-label="<{$smarty.const._LCX_ADM_REBUILD}>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<{$progress.percent|default:1}>">
            <div class="progress-bar progress-bar-striped progress-bar-animated lcx-num" style="width: <{$progress.percent|default:1}>%;"><{$progress.percent|default:1}>%</div>
        </div>
        <div class="small text-body-secondary lcx-num mb-3">
            recid: <{$progress.from}> - <{$progress.to}> / <{$progress.max}>
        </div>

        <form action="rebuild.php" method="post" id="lcx-rebuild-step">
            <input type="hidden" name="op" value="step">
            <input type="hidden" name="page" value="<{$progress.page}>">
            <input type="hidden" name="min" value="<{$progress.min|default:1}>">
            <input type="hidden" name="rec" value="<{$progress.rec}>">
            <input type="hidden" name="max" value="<{$progress.max}>">
            <input type="hidden" name="total" value="<{$progress.total}>">
            <{$token_form}>
            <noscript><button type="submit" class="btn btn-primary"><{$smarty.const._LCX_ADM_REBUILD_NEXT}></button></noscript>
        </form>
    </div>
</div>
<script>document.getElementById('lcx-rebuild-step').submit();</script>
