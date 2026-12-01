<h3><{$smarty.const._LCX_ADM_IMGSLCT}></h3>
<table class="table table-bordered">
    <tr>
        <th style="width: 30%;"><{$smarty.const._LCX_ADM_USEIMG}></th>
        <td>
            <form action="config.php" method="post">
                <label class="radio-inline form-check-inline"><input type="radio" name="USE_IMGORCHR" value="0" <{if !($conf.USE_IMGORCHR|default:0)}>checked<{/if}>> <{$smarty.const._LCX_ADM_IMG}></label>
                <label class="radio-inline form-check-inline"><input type="radio" name="USE_IMGORCHR" value="1" <{if $conf.USE_IMGORCHR|default:0}>checked<{/if}>> <{$smarty.const._LCX_ADM_CHR}></label>
                <input type="hidden" name="op" value="save_image_mode">
                <{$token_form}>
                <button type="submit" class="btn btn-primary btn-sm"><{$smarty.const._SELECT}></button>
            </form>
        </td>
    </tr>
    <{if $conf.USE_IMGORCHR|default:0}>
        <tr>
            <th><{$smarty.const._LCX_ADM_STYLE}></th>
            <td>
                <span style="<{$conf.USE_CHR_STYLE|default:''|escape}>">0123456789</span>
                <form action="config.php" method="post">
                    &lt;span style=&quot;<input type="text" name="USE_CHR_STYLE" maxlength="254" value="<{$conf.USE_CHR_STYLE|default:''|escape}>" style="width: 30em;">&quot;&gt;
                    <input type="hidden" name="op" value="save_char_style">
                    <{$token_form}>
                    <button type="submit" class="btn btn-primary btn-sm"><{$smarty.const._SUBMIT}></button>
                </form>
            </td>
        </tr>
    <{else}>
        <{assign var=current value=$conf.IMG_DIR|default:''}>
        <tr>
            <th><{$smarty.const._LCX_ADM_IMGNOW}></th>
            <td>
                <{for $i=0 to 9}><img src="<{$xoops_url}>/modules/logcounterx/images/<{if $current}><{$current|escape}>/<{/if}><{$i}>.gif" alt="<{$i}>"><{/for}>
                <div class="small text-muted"><{$smarty.const._LCX_ADM_CHGIMG_NOTE}></div>
            </td>
        </tr>
        <tr>
            <th>
                <form action="config.php" method="post">
                    <input type="hidden" name="IMG_DIR" value="">
                    <input type="hidden" name="op" value="save_image_dir">
                    <{$token_form}>
                    <button type="submit" class="btn btn-sm <{if $current == ''}>btn-success<{else}>btn-secondary btn-default<{/if}>"><{$smarty.const._SELECT}></button>
                    <{$smarty.const._LCX_ADM_IMG_DEFAULT}>
                </form>
            </th>
            <td><{for $i=0 to 9}><img src="<{$xoops_url}>/modules/logcounterx/images/<{$i}>.gif" alt="<{$i}>"><{/for}></td>
        </tr>
        <{foreach $image_dirs as $dir => $size}>
            <tr>
                <th>
                    <form action="config.php" method="post">
                        <input type="hidden" name="IMG_DIR" value="<{$dir}>">
                        <input type="hidden" name="op" value="save_image_dir">
                        <{$token_form}>
                        <button type="submit" class="btn btn-sm <{if $current == $dir}>btn-success<{else}>btn-secondary btn-default<{/if}>"><{$smarty.const._SELECT}></button>
                        <{$dir}>
                    </form>
                </th>
                <td><{for $i=0 to 9}><img src="<{$xoops_url}>/modules/logcounterx/images/<{$dir}>/<{$i}>.gif" alt="<{$i}>"<{if $size.width}> width="<{$size.width}>"<{/if}><{if $size.height}> height="<{$size.height}>"<{/if}>><{/for}></td>
            </tr>
        <{/foreach}>
    <{/if}>
</table>
<p><{$smarty.const._LCX_ADM_DIGITMANIA}></p>
