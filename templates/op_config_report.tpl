<h3 class="mb-3"><i class="fa-solid fa-table-list me-2 text-primary" aria-hidden="true"></i><{$smarty.const._LCX_ADM_REPCONF}></h3>

<form action="config.php" method="post">
    <div class="card mb-3">
        <div class="card-header">
            <h4 class="h5 mb-0"><{$smarty.const._LCX_ADM_ROWLIMIT}></h4>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="lcx_REP_ROWLIMIT" class="form-label fw-semibold"><{$smarty.const._LCX_ADM_FOR_GUEST}></label>
                    <input type="number" min="0" id="lcx_REP_ROWLIMIT" name="REP_ROWLIMIT" value="<{$conf.REP_ROWLIMIT|default:''|escape}>" class="form-control lcx-num">
                </div>
                <div class="col-md-4">
                    <label for="lcx_REP_ROWLIMIT_USR" class="form-label fw-semibold"><{$smarty.const._LCX_ADM_FOR_USERS}></label>
                    <input type="number" min="0" id="lcx_REP_ROWLIMIT_USR" name="REP_ROWLIMIT_USR" value="<{$conf.REP_ROWLIMIT_USR|default:''|escape}>" class="form-control lcx-num">
                </div>
                <div class="col-md-4">
                    <label for="lcx_REP_ROWLIMIT_ADM" class="form-label fw-semibold"><{$smarty.const._LCX_ADM_FOR_ADMIN}></label>
                    <input type="number" min="0" id="lcx_REP_ROWLIMIT_ADM" name="REP_ROWLIMIT_ADM" value="<{$conf.REP_ROWLIMIT_ADM|default:''|escape}>" class="form-control lcx-num">
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="h5 mb-0"><{$smarty.const._LCX_ADM_REPCONF}></h4>
        </div>
        <div class="card-body p-0">
            <{foreach $report_keys as $key => $title}>
                <div class="lcx-adm-row row align-items-center g-2 m-0">
                    <div class="col-md-4 fw-semibold"><{$title}></div>
                    <div class="col-md-8">
                        <{foreach $report_levels as $level => $label}>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="lcx_<{$key}>_<{$level}>" name="<{$key}>" value="<{$level}>" <{if ($conf.$key|default:'') == $level}>checked<{/if}>>
                                <label class="form-check-label" for="lcx_<{$key}>_<{$level}>"><{$label}></label>
                            </div>
                        <{/foreach}>
                    </div>
                </div>
            <{/foreach}>
        </div>
        <div class="card-footer bg-body-tertiary">
            <input type="hidden" name="op" value="save_report">
            <{$token_form}>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-check me-1" aria-hidden="true"></i><{$smarty.const._SUBMIT}>
            </button>
        </div>
    </div>
</form>
