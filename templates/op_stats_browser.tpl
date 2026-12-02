<h3 class="mb-3"><i class="fa-solid fa-compass me-2 text-primary" aria-hidden="true"></i><{$smarty.const._LCX_ADM_BROS_NAME}></h3>

<div class="card">
    <div class="card-body p-0">
        <{if !$agents}>
            <p class="p-3 mb-0 text-body-secondary"><{$smarty.const._LCX_ADM_NO_DATA}></p>
        <{else}>
            <div class="table-responsive">
                <table class="table table-sm table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="text-end"><{$smarty.const._LCX_ADM_STAT_COUNT}></th>
                            <th><{$smarty.const._LCX_ADM_STAT_LATEST}></th>
                            <th><{$smarty.const._LCX_ADM_STAT_UA}></th>
                            <th><{$smarty.const._LCX_ADM_STAT_BROWSER}></th>
                            <th><{$smarty.const._LCX_ADM_STAT_OS}></th>
                        </tr>
                    </thead>
                    <tbody>
                        <{foreach $agents as $d}>
                            <tr>
                                <td class="text-end lcx-num fw-semibold"><{$d.cnt}></td>
                                <td class="small text-nowrap lcx-num"><{$d.last|escape}></td>
                                <td class="text-break font-monospace small"><{$d.user_agent|escape}></td>
                                <td class="text-nowrap">
                                    <span><{$d.agent|escape}></span>
                                    <{if $d.robot}>
                                        <span class="badge text-bg-warning ms-1"><{$smarty.const._LCX_ADM_ROBOT_TAG}></span>
                                    <{elseif $d.agent == 'undefined' || $d.agent == 'unknown'}>
                                        <span class="badge text-bg-danger ms-1"><{$smarty.const._LCX_ADM_UNKNOWN_TAG}></span>
                                    <{/if}>
                                </td>
                                <td class="text-nowrap">
                                    <span><{$d.os|escape}></span>
                                    <{if $d.os == 'undefined' || $d.os == 'unknown'}>
                                        <span class="badge text-bg-danger ms-1"><{$smarty.const._LCX_ADM_UNKNOWN_TAG}></span>
                                    <{/if}>
                                </td>
                            </tr>
                        <{/foreach}>
                    </tbody>
                </table>
            </div>
        <{/if}>
    </div>
</div>
