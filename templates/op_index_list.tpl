<h3 class="mb-3"><i class="fa-solid fa-sliders me-2 text-primary" aria-hidden="true"></i><{$smarty.const._LCX_ADM_CONFIG}></h3>

<div class="lcx-adm-status mb-4">
    <div class="lcx-adm-status-item">
        <i class="fa-solid fa-users text-primary" aria-hidden="true"></i>
        <span class="lcx-adm-status-label"><{$smarty.const._LCX_ADM_STATUS_TOTAL}>:</span>
        <span class="lcx-adm-status-val lcx-num"><{$summary.total_count|default:0}></span>
    </div>
    <div class="lcx-adm-status-item">
        <i class="fa-solid fa-database text-primary" aria-hidden="true"></i>
        <span class="lcx-adm-status-label"><{$smarty.const._LCX_ADM_STATUS_LOGS}>:</span>
        <span class="lcx-adm-status-val lcx-num">
            <{$summary.log_total|default:0}> / <{if ($summary.log_limit|default:0) > 0}><{$summary.log_limit}><{else}><{$smarty.const._LCX_ADM_STATUS_UNLIMITED}><{/if}>
        </span>
    </div>
    <div class="lcx-adm-status-item">
        <i class="fa-solid fa-shield-halved <{if ($summary.attack_count|default:0) > 0}>text-danger<{else}>text-success<{/if}>" aria-hidden="true"></i>
        <span class="lcx-adm-status-label"><{$smarty.const._LCX_ADM_STATUS_ATTACKS}>:</span>
        <span class="badge lcx-num <{if ($summary.attack_count|default:0) > 0}>text-bg-danger<{else}>text-bg-success<{/if}>"><{$summary.attack_count|default:0}></span>
    </div>
</div>

<{if $attack_log}>
    <div class="card border-danger mb-4">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2 bg-danger-subtle text-danger-emphasis">
            <h4 class="h5 mb-0">
                <i class="fa-solid fa-triangle-exclamation me-2" aria-hidden="true"></i><{$smarty.const._LCX_ADM_ATTACK_TITLE}>
                <span class="badge text-bg-danger ms-1 lcx-num"><{$summary.attack_count|default:0}></span>
            </h4>
            <button type="button" class="btn btn-danger btn-sm" onclick="delete_attack_log()">
                <i class="fa-solid fa-trash-can me-1" aria-hidden="true"></i><{$smarty.const._LCX_ADM_ATTACK_DELETE}>
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th><{$smarty.const._LCX_ADM_ATTACK_TIME}></th>
                            <th><{$smarty.const._LCX_ADM_ATTACK_REFERER}></th>
                            <th><{$smarty.const._LCX_ADM_ATTACK_HOST}></th>
                            <th><{$smarty.const._LCX_ADM_ATTACK_REQUEST}></th>
                        </tr>
                    </thead>
                    <tbody>
                        <{foreach $attack_log as $row}>
                            <tr>
                                <td class="text-nowrap small lcx-num"><{$row.0|escape}></td>
                                <td class="text-break small"><{$row.1|escape}></td>
                                <td class="text-break small"><{$row.2|escape}></td>
                                <td class="text-break font-monospace small"><{$row.3|escape}></td>
                            </tr>
                        <{/foreach}>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<{/if}>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
    <div class="col">
        <div class="card h-100 lcx-adm-nav-card">
            <div class="card-body">
                <h4 class="h5 card-title d-flex align-items-center gap-2 mb-2">
                    <i class="fa-solid fa-sliders text-primary" aria-hidden="true"></i>
                    <a href="config.php?op=general" class="stretched-link text-decoration-none"><{$smarty.const._LCX_ADM_GENCONF}></a>
                </h4>
                <p class="card-text text-body-secondary mb-0"><{$smarty.const._LCX_ADM_GENCONF_DESC}></p>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 lcx-adm-nav-card">
            <div class="card-body">
                <h4 class="h5 card-title d-flex align-items-center gap-2 mb-2">
                    <i class="fa-solid fa-gear text-primary" aria-hidden="true"></i>
                    <a href="config.php?op=log" class="stretched-link text-decoration-none"><{$smarty.const._LCX_ADM_LOGCONF}></a>
                </h4>
                <p class="card-text text-body-secondary mb-0"><{$smarty.const._LCX_ADM_LOGCONF_DESC}></p>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 lcx-adm-nav-card">
            <div class="card-body">
                <h4 class="h5 card-title d-flex align-items-center gap-2 mb-2">
                    <i class="fa-solid fa-table-list text-primary" aria-hidden="true"></i>
                    <a href="config.php?op=report" class="stretched-link text-decoration-none"><{$smarty.const._LCX_ADM_REPCONF}></a>
                </h4>
                <p class="card-text text-body-secondary mb-0"><{$smarty.const._LCX_ADM_REPCONF_DESC}></p>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 lcx-adm-nav-card">
            <div class="card-body">
                <h4 class="h5 card-title d-flex align-items-center gap-2 mb-2">
                    <i class="fa-solid fa-images text-primary" aria-hidden="true"></i>
                    <a href="config.php?op=image" class="stretched-link text-decoration-none"><{$smarty.const._LCX_ADM_IMGSLCT}></a>
                </h4>
                <p class="card-text text-body-secondary mb-0"><{$smarty.const._LCX_ADM_IMGSLCT_DESC}></p>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 lcx-adm-nav-card">
            <div class="card-body">
                <h4 class="h5 card-title d-flex align-items-center gap-2 mb-2">
                    <i class="fa-solid fa-arrows-rotate text-primary" aria-hidden="true"></i>
                    <a href="rebuild.php" class="stretched-link text-decoration-none"><{$smarty.const._LCX_ADM_REBUILD}></a>
                </h4>
                <p class="card-text text-body-secondary mb-0"><{$smarty.const._LCX_ADM_REBUILD_DESC}></p>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 lcx-adm-nav-card">
            <div class="card-body">
                <h4 class="h5 card-title d-flex align-items-center gap-2 mb-2">
                    <i class="fa-solid fa-compass text-primary" aria-hidden="true"></i>
                    <a href="stats.php?op=browser" class="stretched-link text-decoration-none"><{$smarty.const._LCX_ADM_BROS_NAME}></a>
                </h4>
                <p class="card-text text-body-secondary mb-0"><{$smarty.const._LCX_ADM_BROS_DESC}></p>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 lcx-adm-nav-card">
            <div class="card-body">
                <h4 class="h5 card-title d-flex align-items-center gap-2 mb-2">
                    <i class="fa-solid fa-magnifying-glass text-primary" aria-hidden="true"></i>
                    <a href="stats.php?op=qwords" class="stretched-link text-decoration-none"><{$smarty.const._LCX_ADM_QWORDS_NAME}></a>
                </h4>
                <p class="card-text text-body-secondary mb-0"><{$smarty.const._LCX_ADM_QWORDS_DESC}></p>
            </div>
        </div>
    </div>
</div>
