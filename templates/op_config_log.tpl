<h3 class="mb-3"><i class="fa-solid fa-gear me-2 text-primary" aria-hidden="true"></i><{$smarty.const._LCX_ADM_LOGCONF}></h3>

<form action="config.php" method="post" class="mb-3">
    <div class="card">
        <div class="card-header">
            <h4 class="h5 mb-0"><{$smarty.const._LCX_ADM_SEC_GENERAL}></h4>
        </div>
        <div class="card-body p-0">
            <{foreach $log_keys as $key => $item}>
                <div class="lcx-adm-row row align-items-center g-2 m-0">
                    <div class="col-md-5">
                        <div class="fw-semibold"><{$item.0}></div>
                        <div class="small text-body-secondary"><{$item.1}></div>
                    </div>
                    <div class="col-md-7">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="lcx_<{$key}>_1" name="<{$key}>" value="1" <{if $conf.$key|default:0}>checked<{/if}>>
                            <label class="form-check-label" for="lcx_<{$key}>_1"><{$smarty.const._YES}></label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="lcx_<{$key}>_0" name="<{$key}>" value="0" <{if !($conf.$key|default:0)}>checked<{/if}>>
                            <label class="form-check-label" for="lcx_<{$key}>_0"><{$smarty.const._NO}></label>
                        </div>
                    </div>
                </div>
            <{/foreach}>
        </div>
        <div class="card-footer bg-body-tertiary">
            <input type="hidden" name="op" value="save_log">
            <{$token_form}>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-check me-1" aria-hidden="true"></i><{$smarty.const._SUBMIT}>
            </button>
        </div>
    </div>
</form>

<form action="config.php" method="post" class="mb-3">
    <div class="card">
        <div class="card-header">
            <h4 class="h5 mb-0"><{$smarty.const._LCX_ADM_REPORTING_TITLE}></h4>
        </div>
        <div class="card-body">
            <div class="row align-items-center g-2">
                <div class="col-md-5">
                    <div class="small text-body-secondary"><{$smarty.const._LCX_ADM_REPORTING_DESC}></div>
                </div>
                <div class="col-md-7">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" id="lcx_REP_ROBOT_0" name="REP_ROBOT" value="0" <{if ($conf.REP_ROBOT|default:0) == 0}>checked<{/if}>>
                        <label class="form-check-label" for="lcx_REP_ROBOT_0"><{$smarty.const._LCX_ADM_REPORTING_ALL}></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" id="lcx_REP_ROBOT_1" name="REP_ROBOT" value="1" <{if ($conf.REP_ROBOT|default:0) == 1}>checked<{/if}>>
                        <label class="form-check-label" for="lcx_REP_ROBOT_1"><{$smarty.const._LCX_ADM_REPORTING_WORBT}></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" id="lcx_REP_ROBOT_2" name="REP_ROBOT" value="2" <{if ($conf.REP_ROBOT|default:0) == 2}>checked<{/if}>>
                        <label class="form-check-label" for="lcx_REP_ROBOT_2"><{$smarty.const._LCX_ADM_REPORTING_ROBOT}></label>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer bg-body-tertiary">
            <input type="hidden" name="op" value="save_robot">
            <{$token_form}>
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-check me-1" aria-hidden="true"></i><{$smarty.const._SUBMIT}>
            </button>
        </div>
    </div>
</form>

<div class="card mb-3">
    <div class="card-header">
        <h4 class="h5 mb-0"><{$smarty.const._LCX_ADM_SEC_IGNORE}></h4>
    </div>
    <div class="card-body p-0">
        <div class="lcx-adm-row row align-items-center g-2 m-0">
            <div class="col-md-5">
                <label class="fw-semibold d-block" for="lcx_add_ignore_host"><{$smarty.const._LCX_ADM_ADDIP_TITLE}></label>
                <div class="small text-body-secondary"><{$smarty.const._LCX_ADM_ADDIP_DESC}></div>
            </div>
            <div class="col-md-7">
                <form action="config.php" method="post" class="d-flex flex-wrap gap-2 align-items-center">
                    <input type="text" id="lcx_add_ignore_host" name="value" maxlength="254" class="form-control" style="max-width: 24rem;">
                    <input type="hidden" name="op" value="add_ignore_host">
                    <{$token_form}>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-plus me-1" aria-hidden="true"></i><{$smarty.const._ADD}>
                    </button>
                </form>
            </div>
        </div>

        <div class="lcx-adm-row row align-items-center g-2 m-0">
            <div class="col-md-5 fw-semibold"><{$smarty.const._LCX_ADM_YOURHOST_TITLE}></div>
            <div class="col-md-7 d-flex flex-wrap align-items-center gap-2">
                <code class="fs-6"><{$remote_host|escape}></code>
                <{if !$remote_host_ignored}>
                    <form action="config.php" method="post" class="d-inline">
                        <input type="hidden" name="value" value="<{$remote_host|escape}>">
                        <input type="hidden" name="op" value="add_ignore_host">
                        <{$token_form}>
                        <button type="submit" class="btn btn-secondary btn-sm"><{$smarty.const._LCX_ADM_YOURHOST_ADD}></button>
                    </form>
                <{/if}>
            </div>
        </div>

        <{if $ignore_hosts}>
            <div class="lcx-adm-row row align-items-start g-2 m-0">
                <div class="col-md-5">
                    <div class="fw-semibold"><{$smarty.const._LCX_ADM_DELETEIP_TITLE}></div>
                    <div class="small text-body-secondary"><{$smarty.const._LCX_ADM_DELETEIP_DESC}></div>
                </div>
                <div class="col-md-7">
                    <form action="config.php" method="post">
                        <div class="mb-2">
                            <{foreach $ignore_hosts as $recid => $value}>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="lcx_host_<{$recid}>" name="recid[]" value="<{$recid}>">
                                    <label class="form-check-label font-monospace small" for="lcx_host_<{$recid}>"><{$value|escape}></label>
                                </div>
                            <{/foreach}>
                        </div>
                        <input type="hidden" name="op" value="del_ignore_host">
                        <{$token_form}>
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fa-solid fa-trash-can me-1" aria-hidden="true"></i><{$smarty.const._DELETE}>
                        </button>
                    </form>
                </div>
            </div>
        <{/if}>

        <div class="lcx-adm-row row align-items-center g-2 m-0">
            <div class="col-md-5">
                <label class="fw-semibold d-block" for="lcx_add_ignore_referer"><{$smarty.const._LCX_ADM_ADDREF_TITLE}></label>
                <div class="small text-body-secondary"><{$smarty.const._LCX_ADM_ADDREF_DESC}></div>
            </div>
            <div class="col-md-7">
                <form action="config.php" method="post" class="d-flex flex-wrap gap-2 align-items-center">
                    <input type="text" id="lcx_add_ignore_referer" name="value" maxlength="254" class="form-control" style="max-width: 24rem;">
                    <input type="hidden" name="op" value="add_ignore_referer">
                    <{$token_form}>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-plus me-1" aria-hidden="true"></i><{$smarty.const._ADD}>
                    </button>
                </form>
            </div>
        </div>

        <{if $ignore_referers}>
            <div class="lcx-adm-row row align-items-start g-2 m-0">
                <div class="col-md-5">
                    <div class="fw-semibold"><{$smarty.const._LCX_ADM_DELETEREF_TITLE}></div>
                    <div class="small text-body-secondary"><{$smarty.const._LCX_ADM_DELETEREF_DESC}></div>
                </div>
                <div class="col-md-7">
                    <form action="config.php" method="post">
                        <div class="mb-2">
                            <{foreach $ignore_referers as $recid => $value}>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="lcx_ref_<{$recid}>" name="recid[]" value="<{$recid}>">
                                    <label class="form-check-label font-monospace small text-break" for="lcx_ref_<{$recid}>"><{$value|escape}></label>
                                </div>
                            <{/foreach}>
                        </div>
                        <input type="hidden" name="op" value="del_ignore_referer">
                        <{$token_form}>
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fa-solid fa-trash-can me-1" aria-hidden="true"></i><{$smarty.const._DELETE}>
                        </button>
                    </form>
                </div>
            </div>
        <{/if}>
    </div>
</div>

<div class="card border-warning">
    <div class="card-header bg-warning-subtle text-warning-emphasis">
        <h4 class="h5 mb-0">
            <i class="fa-solid fa-triangle-exclamation me-2" aria-hidden="true"></i><{$smarty.const._LCX_ADM_SEC_DANGER}>
        </h4>
    </div>
    <div class="card-body p-0">
        <div class="lcx-adm-row small text-body-secondary">
            <{$smarty.const._LCX_ADM_DANGER_HINT}>
        </div>
        <div class="lcx-adm-row row align-items-center g-2 m-0">
            <div class="col-md-5">
                <label class="fw-semibold d-block" for="lcx_save_count"><{$smarty.const._LCX_ADM_RESETCOUNT_TITLE}></label>
                <div class="small text-body-secondary"><{$smarty.const._LCX_ADM_RESETCOUNT_DESC}></div>
            </div>
            <div class="col-md-7">
                <form action="config.php" method="post" class="d-flex flex-wrap gap-2 align-items-center mb-1">
                    <input type="number" id="lcx_save_count" name="count" min="0" value="<{$total}>" class="form-control lcx-num" style="max-width: 10rem;">
                    <input type="hidden" name="op" value="save_count">
                    <{$token_form}>
                    <button type="submit" class="btn btn-primary btn-sm"><{$smarty.const._SUBMIT}></button>
                </form>
                <div class="small text-body-secondary lcx-num"><{$log_count}> <{$smarty.const._LCX_ADM_LOGCOUNT_TITLE}></div>
            </div>
        </div>
        <div class="lcx-adm-row row align-items-center g-2 m-0">
            <div class="col-md-5">
                <label class="fw-semibold d-block" for="lcx_TIME_OFFSET"><{$smarty.const._LCX_ADM_TIMEOFFSET_NAME}></label>
                <div class="small text-body-secondary"><{$smarty.const._LCX_ADM_TIMEOFFSET_DESC}></div>
            </div>
            <div class="col-md-7">
                <form action="config.php" method="post" class="d-flex flex-wrap gap-2 align-items-center mb-1">
                    <input type="number" id="lcx_TIME_OFFSET" name="TIME_OFFSET" value="<{$conf.TIME_OFFSET|default:0|escape}>" min="-12" max="12" class="form-control lcx-num" style="max-width: 7rem;">
                    <input type="hidden" name="op" value="save_time_offset">
                    <{$token_form}>
                    <button type="submit" class="btn btn-primary btn-sm"><{$smarty.const._SUBMIT}></button>
                </form>
                <div class="small text-body-secondary lcx-num">
                    <{$smarty.const._LCX_ADM_TIMEOFFSET_SVTM}><{$server_time}> &nbsp;|&nbsp; <{$smarty.const._LCX_ADM_TIMEOFFSET_ADTM}><{$offset_time}>
                </div>
            </div>
        </div>
    </div>
</div>
