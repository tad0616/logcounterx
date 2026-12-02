<{* 第 3 層左卡：訪客環境一覽（OS 與瀏覽器品牌圖示磚＋完整排行折疊） *}>
<{if $clients && $clients.groups}>
<section id="lcx-clients" class="lcx-card<{if $full|default:false}> lcx-card--full<{/if}>">
    <header class="lcx-card-head">
        <h4 class="lcx-card-title">
            <i class="fa-solid fa-laptop-code" aria-hidden="true"></i>
            <span><{$smarty.const._LCX_CLIENTS_TITLE}></span>
        </h4>
    </header>

    <{foreach $clients.groups as $grp}>
        <div class="lcx-client-group" id="lcx-<{$grp.key}>">
            <h5 class="lcx-client-subtitle"><{$grp.title}></h5>
            <{if !$grp.items}>
                <p class="lcx-empty"><{$smarty.const._LCX_NO_DATA}></p>
            <{else}>
                <div class="lcx-client-grid">
                    <{foreach $grp.top as $item}>
                        <div class="lcx-client-tile"<{if ($item.ShortName|default:'') != ($item.Name|default:'')}> title="<{$item.Name}>"<{/if}>>
                            <i class="<{$item.Icon|default:'fa-solid fa-globe'}> lcx-client-icon" aria-hidden="true"></i>
                            <div class="lcx-client-name"><{$item.ShortName}></div>
                            <div class="lcx-client-stat lcx-num"><{$item.FormattedCount}> (<{$item.Percent|default:0}>%)</div>
                        </div>
                    <{/foreach}>
                </div>

                <{if $grp.has_more}>
                    <details class="lcx-details">
                        <summary>
                            <i class="fa-solid fa-list-ol" aria-hidden="true"></i>
                            <span><{$smarty.const._LCX_CLIENTS_MORE}> (<{$grp.title}>)</span>
                        </summary>
                        <ul class="lcx-rows">
                            <{foreach $grp.items as $rec}>
                                <li class="lcx-row">
                                    <div class="lcx-row-name"><{$rec.Name}></div>
                                    <div class="lcx-bar-track" role="progressbar" aria-label="<{$rec.Name}>: <{$rec.FormattedCount}>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<{$rec.BarPercent|default:0}>">
                                        <{if ($rec.BarPercent|default:0) > 0}><div class="lcx-bar-human" style="width: <{$rec.BarPercent}>%;"></div><{/if}>
                                    </div>
                                    <div class="lcx-row-val lcx-num">
                                        <{$rec.FormattedCount}><span class="lcx-row-pct">(<{$rec.Percent|default:0}>%)</span>
                                    </div>
                                </li>
                            <{/foreach}>
                        </ul>
                    </details>
                <{/if}>
            <{/if}>
        </div>
    <{/foreach}>
</section>
<{/if}>
