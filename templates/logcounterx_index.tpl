<div class="lcx-report">
    <header class="lcx-topbar">
        <h3 class="lcx-title">
            <i class="fa-solid fa-chart-column" aria-hidden="true"></i>
            <span><{$smarty.const._LCX_TOTAL}></span>
        </h3>
        <span class="lcx-site-pill">
            <i class="fa-solid fa-globe" aria-hidden="true"></i>
            <span><{$xoops_url}></span>
        </span>
    </header>

    <nav class="lcx-nav" aria-label="<{$smarty.const._LCX_NAV_LABEL}>">
        <a class="lcx-nav-link" href="#lcx-overview"><i class="fa-solid fa-gauge" aria-hidden="true"></i><span><{$smarty.const._LCX_DASH_OVERVIEW}></span></a>
        <{if $dashboard.clients}><a class="lcx-nav-link" href="#lcx-clients"><i class="fa-solid fa-laptop-code" aria-hidden="true"></i><span><{$smarty.const._LCX_CLIENTS_TITLE}></span></a><{/if}>
        <{if $dashboard.recent_chart}><a class="lcx-nav-link" href="#lcx-recent"><i class="fa-solid fa-chart-area" aria-hidden="true"></i><span><{$dashboard.recent_chart.title|default:$smarty.const._LCX_TREND_TITLE}></span></a><{/if}>
        <{if $hours && $hours.Title}><a class="lcx-nav-link" href="#lcx-hours"><i class="fa-regular fa-clock" aria-hidden="true"></i><span><{$hours.Title}></span></a><{/if}>
        <{if $record && $record.Title}><a class="lcx-nav-link" href="#lcx-record"><i class="fa-solid fa-trophy" aria-hidden="true"></i><span><{$record.Title}></span></a><{/if}>
        <{if $weekday && $weekday.Title}><a class="lcx-nav-link" href="#lcx-weekday"><i class="fa-solid fa-calendar-week" aria-hidden="true"></i><span><{$weekday.Title}></span></a><{/if}>
        <{if $ref_short && $ref_short.Title}><a class="lcx-nav-link" href="#lcx-ref_short"><i class="fa-solid fa-share-nodes" aria-hidden="true"></i><span><{$ref_short.Title}></span></a><{/if}>
        <{if $qword && $qword.Title}><a class="lcx-nav-link" href="#lcx-qword"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><span><{$qword.Title}></span></a><{/if}>
        <{if $host && $host.Title}><a class="lcx-nav-link" href="#lcx-host"><i class="fa-solid fa-server" aria-hidden="true"></i><span><{$host.Title}></span></a><{/if}>
        <{if $uname && $uname.Title}><a class="lcx-nav-link" href="#lcx-uname"><i class="fa-solid fa-user" aria-hidden="true"></i><span><{$uname.Title}></span></a><{/if}>
        <{if $referer && $referer.Title}><a class="lcx-nav-link" href="#lcx-referer"><i class="fa-solid fa-link" aria-hidden="true"></i><span><{$referer.Title}></span></a><{/if}>
        <{if $referer2 && $referer2.Title}><a class="lcx-nav-link" href="#lcx-referer2"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i><span><{$referer2.Title}><{$smarty.const._LCX_EXCEPT_SE}></span></a><{/if}>
        <{if $pathinfo && $pathinfo.Title}><a class="lcx-nav-link" href="#lcx-pathinfo"><i class="fa-regular fa-file-lines" aria-hidden="true"></i><span><{$pathinfo.Title}></span></a><{/if}>
    </nav>

    <{* 第 1 層：4 張圓環進度卡 *}>
    <{if $dashboard.rings|default:false}>
        <section class="lcx-rings" aria-label="<{$smarty.const._LCX_RING_SECTION}>">
            <{foreach $dashboard.rings as $ring}>
                <div class="lcx-ring-card">
                    <div class="lcx-ring" style="--lcx-pct: <{$ring.percent|default:0}>;">
                        <div class="lcx-ring-inner lcx-num"><{$ring.percent|default:0}>%</div>
                    </div>
                    <div class="lcx-ring-meta">
                        <div class="lcx-ring-title"><{$ring.title}></div>
                        <div class="lcx-ring-val lcx-num">
                            <span class="lcx-ring-accent"><{$ring.accent}></span>
                            <span class="lcx-ring-rest"><{$ring.rest}></span>
                        </div>
                        <{if $ring.sub|default:''}>
                            <div class="lcx-ring-sub"><{$ring.sub}></div>
                        <{/if}>
                    </div>
                </div>
            <{/foreach}>
        </section>
    <{/if}>

    <{* 第 2 層：Overview 總覽卡片 *}>
    <{if $dashboard.overview|default:false}>
        <section id="lcx-overview" class="lcx-overview-card">
            <header class="lcx-card-head">
                <h4 class="lcx-card-title">
                    <i class="fa-solid fa-gauge" aria-hidden="true"></i>
                    <span><{$smarty.const._LCX_DASH_OVERVIEW}></span>
                </h4>
            </header>
            <div class="lcx-overview-grid">
                <{foreach $dashboard.overview as $tile}>
                    <div class="lcx-ov-tile">
                        <div class="lcx-ov-head">
                            <span class="lcx-ov-title"><{$tile.title}></span>
                            <i class="<{$tile.icon}>" aria-hidden="true"></i>
                        </div>
                        <div class="lcx-ov-nums">
                            <span class="lcx-ov-primary lcx-num"><{$tile.primary_label}>: <{$tile.primary_value}></span>
                            <span class="lcx-ov-secondary lcx-num"><{$tile.secondary_label}>: <{$tile.secondary_value}></span>
                        </div>
                        <div class="lcx-ov-footer lcx-num"><{$tile.footer_label}>: <{$tile.footer_value}></div>
                    </div>
                <{/foreach}>
            </div>
        </section>
    <{/if}>

    <{* 第 3 層：左卡訪客環境 ＋ 右卡近日每日流量趨勢 *}>
    <{if $dashboard.clients || $dashboard.recent_chart}>
        <div class="lcx-feature-grid">
            <{if $dashboard.clients}>
                <{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_clients.tpl" clients=$dashboard.clients full=(!$dashboard.recent_chart)}>
            <{/if}>
            <{if $dashboard.recent_chart}>
                <{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_trend.tpl" chart=$dashboard.recent_chart full=(!$dashboard.clients)}>
            <{/if}>
        </div>
    <{/if}>

    <{* 第 4 層：其餘詳細報表卡片（不重複輸出已於第 3 層顯示之 os / browser / recent） *}>
    <div class="lcx-grid">
        <{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_hours.tpl" id='hours' icon='fa-regular fa-clock' section=$hours}>

        <{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" id='record' icon='fa-solid fa-trophy' full=false section=$record kind='robot' link=false percent=false note=''}>
        <{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" id='weekday' icon='fa-solid fa-calendar-week' full=false section=$weekday kind='bar' link=false percent=true note=''}>
        <{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" id='ref_short' icon='fa-solid fa-share-nodes' full=false section=$ref_short kind='bar' link=true percent=false note=''}>
        <{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" id='qword' icon='fa-solid fa-magnifying-glass' full=false section=$qword kind='bar' link=false percent=false note=''}>
        <{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" id='host' icon='fa-solid fa-server' full=false section=$host kind='bar' link=false percent=false note=''}>
        <{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" id='uname' icon='fa-solid fa-user' full=false section=$uname kind='bar' link=false percent=false note=''}>

        <{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" id='referer' icon='fa-solid fa-link' full=true section=$referer kind='list' link=true percent=false note=''}>
        <{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" id='referer2' icon='fa-solid fa-arrow-up-right-from-square' full=true section=$referer2 kind='list' link=true percent=false note=$smarty.const._LCX_EXCEPT_SE}>
        <{include file="$xoops_rootpath/modules/logcounterx/templates/sub_report_section.tpl" id='pathinfo' icon='fa-regular fa-file-lines' full=true section=$pathinfo kind='path' link=false percent=false note=''}>
    </div>

    <footer class="lcx-credit">
        <a href="http://xoops.taquino.net/" target="_blank" rel="noopener noreferrer" aria-label="LogCounterX by Taq (<{$smarty.const._LCX_NEW_WINDOW}>)">LogCounterX by Taq</a>
    </footer>
</div>
