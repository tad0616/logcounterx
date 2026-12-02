<h3 class="mb-3"><i class="fa-solid fa-magnifying-glass me-2 text-primary" aria-hidden="true"></i><{$smarty.const._LCX_ADM_QWORDS_NAME}></h3>

<div class="card">
    <div class="card-body p-0">
        <{if !$qwords.words && !$qwords.long}>
            <p class="p-3 mb-0 text-body-secondary"><{$smarty.const._LCX_ADM_NO_DATA}></p>
        <{else}>
            <div class="table-responsive">
                <table class="table table-sm table-striped align-middle mb-0">
                    <{if $qwords.words}>
                        <thead>
                            <tr>
                                <th class="text-end" style="width: 6rem;"><{$smarty.const._LCX_ADM_STAT_COUNT}></th>
                                <th><{$smarty.const._LCX_ADM_STAT_WORD}></th>
                            </tr>
                        </thead>
                        <tbody>
                            <{foreach $qwords.words as $g}>
                                <tr>
                                    <td class="text-end lcx-num fw-semibold"><{$g.count}></td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            <{foreach $g.words as $w}>
                                                <span class="badge text-bg-light border text-dark fw-normal fs-6"><{$w|escape}></span>
                                            <{/foreach}>
                                        </div>
                                    </td>
                                </tr>
                            <{/foreach}>
                        </tbody>
                    <{/if}>
                    <{if $qwords.long}>
                        <thead>
                            <tr>
                                <th class="text-end" style="width: 6rem;"><{$smarty.const._LCX_ADM_STAT_COUNT}></th>
                                <th><{$smarty.const._LCX_ADM_STAT_LONG}></th>
                            </tr>
                        </thead>
                        <tbody>
                            <{foreach $qwords.long as $g}>
                                <tr>
                                    <td class="text-end lcx-num fw-semibold"><{$g.count}></td>
                                    <td class="text-break small">
                                        <{foreach $g.words as $w}><{if !$w@first}><br><{/if}><{$w|escape}><{/foreach}>
                                    </td>
                                </tr>
                            <{/foreach}>
                        </tbody>
                    <{/if}>
                </table>
            </div>
        <{/if}>
    </div>
</div>
