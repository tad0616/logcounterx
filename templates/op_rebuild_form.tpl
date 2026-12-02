<h3 class="mb-3"><i class="fa-solid fa-arrows-rotate me-2 text-primary" aria-hidden="true"></i><{$smarty.const._LCX_ADM_REBUILD}></h3>

<div class="card">
    <div class="card-body">
        <p class="mb-3"><{$smarty.const._LCX_ADM_REBUILD_DESC}></p>
        <form action="rebuild.php" method="post">
            <input type="hidden" name="op" value="start">
            <{$token_form}>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-play me-1" aria-hidden="true"></i><{$smarty.const._LCX_ADM_REBUILD_START}>
            </button>
        </form>
    </div>
</div>
