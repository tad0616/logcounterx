<h3 class="mb-3"><i class="fa-solid fa-sliders me-2 text-primary" aria-hidden="true"></i><{$smarty.const._LCX_ADM_GENCONF}></h3>

<form action="config.php" method="post">
    <div class="card">
        <div class="card-body p-0">
            <{foreach $general_keys as $key => $item}>
                <div class="lcx-adm-row row align-items-center g-2 m-0">
                    <div class="col-md-5">
                        <label class="fw-semibold d-block" for="lcx_<{$key}>"><{$item.0}></label>
                        <div class="small text-body-secondary"><{$item.1}></div>
                    </div>
                    <div class="col-md-7">
                        <{if $item.2 == 'yesno'}>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="lcx_<{$key}>_1" name="<{$key}>" value="1" <{if $conf.$key|default:0}>checked<{/if}>>
                                <label class="form-check-label" for="lcx_<{$key}>_1"><{$smarty.const._YES}></label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="lcx_<{$key}>_0" name="<{$key}>" value="0" <{if !($conf.$key|default:0)}>checked<{/if}>>
                                <label class="form-check-label" for="lcx_<{$key}>_0"><{$smarty.const._NO}></label>
                            </div>
                        <{else}>
                            <input type="number" min="0" id="lcx_<{$key}>" name="<{$key}>" value="<{$conf.$key|default:''|escape}>" class="form-control lcx-num" style="max-width: 12rem;">
                        <{/if}>
                    </div>
                </div>
            <{/foreach}>
        </div>
        <div class="card-footer bg-body-tertiary">
            <input type="hidden" name="op" value="save_general">
            <{$token_form}>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-check me-1" aria-hidden="true"></i><{$smarty.const._SUBMIT}>
            </button>
        </div>
    </div>
</form>
