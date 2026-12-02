<h3 class="mb-3"><i class="fa-solid fa-images me-2 text-primary" aria-hidden="true"></i><{$smarty.const._LCX_ADM_IMGSLCT}></h3>

<div class="card mb-3">
    <div class="card-header">
        <h4 class="h5 mb-0"><{$smarty.const._LCX_ADM_USEIMG}></h4>
    </div>
    <div class="card-body">
        <form action="config.php" method="post" class="d-flex flex-wrap align-items-center gap-3">
            <div class="form-check form-check-inline mb-0">
                <input class="form-check-input" type="radio" id="lcx_mode_img" name="USE_IMGORCHR" value="0" <{if !($conf.USE_IMGORCHR|default:0)}>checked<{/if}>>
                <label class="form-check-label" for="lcx_mode_img"><{$smarty.const._LCX_ADM_IMG}></label>
            </div>
            <div class="form-check form-check-inline mb-0">
                <input class="form-check-input" type="radio" id="lcx_mode_chr" name="USE_IMGORCHR" value="1" <{if $conf.USE_IMGORCHR|default:0}>checked<{/if}>>
                <label class="form-check-label" for="lcx_mode_chr"><{$smarty.const._LCX_ADM_CHR}></label>
            </div>
            <input type="hidden" name="op" value="save_image_mode">
            <{$token_form}>
            <button type="submit" class="btn btn-primary btn-sm"><{$smarty.const._SELECT}></button>
        </form>
    </div>
</div>

<{if $conf.USE_IMGORCHR|default:0}>
    <div class="card">
        <div class="card-header">
            <h4 class="h5 mb-0"><{$smarty.const._LCX_ADM_STYLE}></h4>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <div class="small text-body-secondary mb-1"><{$smarty.const._LCX_ADM_STYLE_PREVIEW}></div>
                <div class="lcx-adm-chr-preview">
                    <span id="lcx-chr-preview" class="lcx-adm-chr-default" style="<{$conf.USE_CHR_STYLE|default:''|escape}>">0123456789</span>
                </div>
            </div>

            <form action="config.php" method="post">
                <div class="input-group mb-3">
                    <span class="input-group-text font-monospace">&lt;span style=&quot;</span>
                    <input type="text" id="lcx-chr-style" name="USE_CHR_STYLE" maxlength="254" class="form-control font-monospace" value="<{$conf.USE_CHR_STYLE|default:''|escape}>" oninput="document.getElementById('lcx-chr-preview').setAttribute('style', this.value);">
                    <span class="input-group-text font-monospace">&quot;&gt;</span>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="small text-body-secondary me-1"><{$smarty.const._LCX_ADM_STYLE_PRESETS}>:</span>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="var v='font-weight: 700; color: #1f5f8b; letter-spacing: 0.05em;'; document.getElementById('lcx-chr-style').value=v; document.getElementById('lcx-chr-preview').setAttribute('style', v);"><{$smarty.const._LCX_ADM_PRESET_CLEAN}></button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="var v='background: #1f5f8b; color: #ffffff; padding: 2px 10px; border-radius: 6px; font-weight: 700;'; document.getElementById('lcx-chr-style').value=v; document.getElementById('lcx-chr-preview').setAttribute('style', v);"><{$smarty.const._LCX_ADM_PRESET_BADGE}></button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="var v='font-family: monospace; background: #0f172a; color: #38bdf8; padding: 2px 8px; border-radius: 4px; font-weight: 700;'; document.getElementById('lcx-chr-style').value=v; document.getElementById('lcx-chr-preview').setAttribute('style', v);"><{$smarty.const._LCX_ADM_PRESET_MONO}></button>
                    <button type="button" class="btn btn-light border text-dark btn-sm" onclick="document.getElementById('lcx-chr-style').value=''; document.getElementById('lcx-chr-preview').setAttribute('style', '');"><{$smarty.const._LCX_ADM_PRESET_CLEAR}></button>
                </div>

                <input type="hidden" name="op" value="save_char_style">
                <{$token_form}>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-check me-1" aria-hidden="true"></i><{$smarty.const._SUBMIT}>
                </button>
            </form>
        </div>
    </div>
<{else}>
    <{assign var=current value=$conf.IMG_DIR|default:''}>

    <div class="alert alert-info py-2 mb-3">
        <i class="fa-solid fa-circle-info me-1" aria-hidden="true"></i><{$smarty.const._LCX_ADM_CHGIMG_NOTE}>
    </div>

    <input type="checkbox" id="lcx-dark-bg" class="lcx-dark-toggle form-check-input">
    <label for="lcx-dark-bg" class="form-check-label ms-1 mb-3 fw-medium"><{$smarty.const._LCX_ADM_IMG_DARK_BG}></label>

    <div class="card mb-3 lcx-img-current">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h4 class="h5 mb-0"><{$smarty.const._LCX_ADM_IMGNOW}></h4>
            <span class="badge text-bg-primary"><{if $current}><{$current|escape}><{else}><{$smarty.const._LCX_ADM_IMG_DEFAULT}><{/if}></span>
        </div>
        <div class="card-body">
            <div class="lcx-adm-img-preview">
                <{for $i=0 to 9}><img src="<{$xoops_url}>/modules/logcounterx/images/<{if $current}><{$current|escape}>/<{/if}><{$i}>.gif" alt="<{$i}>"><{/for}>
            </div>
        </div>
    </div>

    <div class="lcx-img-grid row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
        <div class="col">
            <div class="card h-100 <{if $current == ''}>border-primary border-2<{/if}>">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span class="fw-semibold"><{$smarty.const._LCX_ADM_IMG_DEFAULT}></span>
                    <{if $current == ''}><span class="badge text-bg-primary"><{$smarty.const._LCX_ADM_IMG_CURRENT}></span><{/if}>
                </div>
                <div class="card-body">
                    <div class="lcx-adm-img-preview">
                        <{for $i=0 to 9}><img src="<{$xoops_url}>/modules/logcounterx/images/<{$i}>.gif" alt="<{$i}>"><{/for}>
                    </div>
                </div>
                <div class="card-footer bg-body-tertiary">
                    <form action="config.php" method="post">
                        <input type="hidden" name="IMG_DIR" value="">
                        <input type="hidden" name="op" value="save_image_dir">
                        <{$token_form}>
                        <button type="submit" class="btn btn-sm <{if $current == ''}>btn-success<{else}>btn-primary<{/if}>"><{$smarty.const._SELECT}></button>
                    </form>
                </div>
            </div>
        </div>

        <{foreach $image_dirs as $dir => $size}>
            <div class="col">
                <div class="card h-100 <{if $current == $dir}>border-primary border-2<{/if}>">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <span class="fw-semibold"><{$dir|escape}></span>
                        <{if $current == $dir}><span class="badge text-bg-primary"><{$smarty.const._LCX_ADM_IMG_CURRENT}></span><{/if}>
                    </div>
                    <div class="card-body">
                        <div class="lcx-adm-img-preview">
                            <{for $i=0 to 9}><img src="<{$xoops_url}>/modules/logcounterx/images/<{$dir|escape}>/<{$i}>.gif" alt="<{$i}>"<{if $size.width}> width="<{$size.width}>"<{/if}><{if $size.height}> height="<{$size.height}>"<{/if}>><{/for}>
                        </div>
                    </div>
                    <div class="card-footer bg-body-tertiary">
                        <form action="config.php" method="post">
                            <input type="hidden" name="IMG_DIR" value="<{$dir|escape}>">
                            <input type="hidden" name="op" value="save_image_dir">
                            <{$token_form}>
                            <button type="submit" class="btn btn-sm <{if $current == $dir}>btn-success<{else}>btn-primary<{/if}>"><{$smarty.const._SELECT}></button>
                        </form>
                    </div>
                </div>
            </div>
        <{/foreach}>
    </div>

    <p class="mt-3 text-body-secondary small"><{$smarty.const._LCX_ADM_DIGITMANIA}></p>
<{/if}>
