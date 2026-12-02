<{* 第 3 層右卡：近日每日流量趨勢（純 SVG 平滑曲線面積圖＋明細表折疊） *}>
<{if $chart}>
<section id="lcx-recent" class="lcx-card<{if $full|default:false}> lcx-card--full<{/if}>">
    <header class="lcx-card-head">
        <h4 class="lcx-card-title">
            <i class="fa-solid fa-chart-area" aria-hidden="true"></i>
            <span><{$chart.title|default:$smarty.const._LCX_TREND_TITLE}></span>
        </h4>
        <{if !$chart.no_robot}>
            <div class="lcx-legend">
                <span class="lcx-legend-item"><span class="lcx-legend-swatch lcx-legend-swatch--human" aria-hidden="true"></span><{$smarty.const._LCX_HUMAN}></span>
                <span class="lcx-legend-item"><span class="lcx-legend-swatch lcx-legend-swatch--robot" aria-hidden="true"></span><{$smarty.const._LCX_ROBOT}></span>
            </div>
        <{/if}>
    </header>

    <{if !$chart.has_data}>
        <p class="lcx-empty"><{$smarty.const._LCX_NO_DATA}></p>
    <{else}>
        <div class="lcx-chart-stats">
            <div>
                <div class="lcx-chart-stat-label"><span class="lcx-dot lcx-dot--human" aria-hidden="true"></span><{$smarty.const._LCX_HUMAN}></div>
                <div class="lcx-chart-stat-val lcx-num"><{$chart.summary.human|default:0}></div>
            </div>
            <div>
                <{if !$chart.no_robot}>
                    <div class="lcx-chart-stat-label"><span class="lcx-dot lcx-dot--robot" aria-hidden="true"></span><{$smarty.const._LCX_ROBOT}></div>
                    <div class="lcx-chart-stat-val lcx-num"><{$chart.summary.robot|default:0}></div>
                <{else}>
                    <div class="lcx-chart-stat-label"><{$smarty.const._LCX_TREND_DAYS}></div>
                    <div class="lcx-chart-stat-val lcx-num"><{$chart.summary.days|default:0}></div>
                <{/if}>
            </div>
            <div>
                <div class="lcx-chart-stat-label"><{$smarty.const._LCX_TREND_MAX}></div>
                <div class="lcx-chart-stat-val lcx-num"><{$chart.summary.max|default:0}></div>
            </div>
            <div>
                <div class="lcx-chart-stat-label"><{$smarty.const._LCX_TREND_AVG}></div>
                <div class="lcx-chart-stat-val lcx-num"><{$chart.summary.avg|default:0}></div>
            </div>
        </div>

        <div class="lcx-svg-wrap">
            <svg class="lcx-svg-chart" viewBox="0 0 600 220" role="img" aria-label="<{$chart.title|default:$smarty.const._LCX_TREND_TITLE}>">
                <{foreach $chart.ticks as $tick}>
                    <line class="lcx-svg-gridline" x1="<{$chart.left}>" y1="<{$tick.y}>" x2="<{$chart.right}>" y2="<{$tick.y}>" />
                    <text class="lcx-svg-label" x="40" y="<{$tick.y}>" text-anchor="end" dominant-baseline="middle"><{$tick.label}></text>
                <{/foreach}>

                <line class="lcx-svg-axis" x1="<{$chart.left}>" y1="<{$chart.bottom}>" x2="<{$chart.right}>" y2="<{$chart.bottom}>" />

                <{foreach $chart.x_labels as $xl}>
                    <text class="lcx-svg-label" x="<{$xl.x}>" y="204" text-anchor="middle"><{$xl.label}></text>
                <{/foreach}>

                <{if $chart.human_area}>
                    <path class="lcx-svg-area-human" d="<{$chart.human_area}>" />
                <{/if}>
                <{if $chart.human_line}>
                    <path class="lcx-svg-line-human" d="<{$chart.human_line}>" />
                <{/if}>
                <{if $chart.has_robot_line}>
                    <path class="lcx-svg-line-robot" d="<{$chart.robot_line}>" />
                <{/if}>

                <{if $chart.has_robot_line}>
                    <{foreach $chart.points as $pt}>
                        <circle class="lcx-svg-pt-robot" cx="<{$pt.x}>" cy="<{$pt.y_robot}>" r="3">
                            <title><{$pt.date}> — <{$smarty.const._LCX_ROBOT}>: <{$pt.robot}></title>
                        </circle>
                    <{/foreach}>
                <{/if}>

                <{foreach $chart.points as $pt}>
                    <circle class="lcx-svg-pt-human" cx="<{$pt.x}>" cy="<{$pt.y_human}>" r="3.5">
                        <title><{$pt.date}> — <{$smarty.const._LCX_COUNT_COL}>: <{$pt.total}><{if !$chart.no_robot}> (<{$smarty.const._LCX_HUMAN}>: <{$pt.human}> / <{$smarty.const._LCX_ROBOT}>: <{$pt.robot}>)<{/if}></title>
                    </circle>
                <{/foreach}>
            </svg>
        </div>

        <details class="lcx-details">
            <summary>
                <i class="fa-solid fa-table" aria-hidden="true"></i>
                <span><{$smarty.const._LCX_TREND_TABLE_TOGGLE}></span>
            </summary>
            <div class="lcx-table-wrap">
                <table class="lcx-table">
                    <caption><{$chart.title|default:$smarty.const._LCX_TREND_TITLE}></caption>
                    <thead>
                        <tr>
                            <th scope="col"><{$smarty.const._LCX_DATE_COL}></th>
                            <{if !$chart.no_robot}>
                                <th scope="col" class="lcx-col-num"><{$smarty.const._LCX_HUMAN}></th>
                                <th scope="col" class="lcx-col-num"><{$smarty.const._LCX_ROBOT}></th>
                            <{/if}>
                            <th scope="col" class="lcx-col-num"><{$smarty.const._LCX_COUNT_COL}></th>
                        </tr>
                    </thead>
                    <tbody>
                        <{foreach $chart.table_rows as $rec}>
                            <tr>
                                <th scope="row" class="lcx-num"><{$rec.Name}></th>
                                <{if !$chart.no_robot}>
                                    <td class="lcx-col-num lcx-num"><{$rec.FormattedNoRobot|default:0}></td>
                                    <td class="lcx-col-num lcx-num"><{$rec.FormattedRobot|default:0}></td>
                                <{/if}>
                                <td class="lcx-col-num lcx-num"><{$rec.FormattedCount}></td>
                            </tr>
                        <{/foreach}>
                    </tbody>
                </table>
            </div>
        </details>
    <{/if}>
</section>
<{/if}>
