<{* 24 小時純 CSS 垂直柱狀圖卡片＋原生折疊詳細數據表 *}>
<{if $section && $section.Title}>
<section id="lcx-<{$id|default:'hours'}>" class="lcx-card lcx-card--full">
    <header class="lcx-card-head">
        <h4 class="lcx-card-title">
            <i class="<{$icon|default:'fa-regular fa-clock'}>" aria-hidden="true"></i>
            <span><{$section.Title}></span>
        </h4>
        <{if !($cfg.NO_ROBOT_COUNT|default:false)}>
            <div class="lcx-legend">
                <span class="lcx-legend-item"><span class="lcx-legend-swatch lcx-legend-swatch--human" aria-hidden="true"></span><{$smarty.const._LCX_HUMAN}></span>
                <span class="lcx-legend-item"><span class="lcx-legend-swatch lcx-legend-swatch--robot" aria-hidden="true"></span><{$smarty.const._LCX_ROBOT}></span>
            </div>
        <{/if}>
    </header>

    <{if !$section.Data}>
        <p class="lcx-empty"><{$smarty.const._LCX_NO_DATA}></p>
    <{else}>
        <div class="lcx-hours-scroll">
            <div class="lcx-hours-grid">
                <{foreach $section.Data as $rec}>
                    <div class="lcx-hour-col" title="<{$rec.Name}>:00 — <{$rec.FormattedCount}> (<{$rec.Percent|default:0}>%)<{if !($cfg.NO_ROBOT_COUNT|default:false)}> | <{$smarty.const._LCX_HUMAN}> <{$rec.FormattedNoRobot|default:0}> / <{$smarty.const._LCX_ROBOT}> <{$rec.FormattedRobot|default:0}><{/if}>">
                        <span class="lcx-hour-val lcx-num"><{$rec.FormattedCount}></span>
                        <div class="lcx-hour-track" role="img" aria-label="<{$rec.Name}>: <{$rec.FormattedCount}> (<{$rec.Percent|default:0}>%)">
                            <{if !($cfg.NO_ROBOT_COUNT|default:false)}>
                                <{if ($rec.RobotPercent|default:0) > 0}><div class="lcx-hour-seg-robot" style="height: <{$rec.RobotPercent}>%;"></div><{/if}>
                                <{if ($rec.NoRobotPercent|default:0) > 0}><div class="lcx-hour-seg-human" style="height: <{$rec.NoRobotPercent}>%;"></div><{/if}>
                            <{elseif ($rec.BarPercent|default:0) > 0}>
                                <div class="lcx-hour-seg-human" style="height: <{$rec.BarPercent}>%;"></div>
                            <{/if}>
                        </div>
                        <span class="lcx-hour-label lcx-num"><{$rec.Name}></span>
                    </div>
                <{/foreach}>
            </div>
        </div>

        <details class="lcx-details">
            <summary>
                <i class="fa-solid fa-table" aria-hidden="true"></i>
                <span><{$smarty.const._LCX_HOURS_TABLE_TOGGLE}></span>
            </summary>
            <div class="lcx-table-wrap">
                <table class="lcx-table">
                    <caption><{$section.Title}></caption>
                    <thead>
                        <tr>
                            <th scope="col"><{$smarty.const._LCX_HOUR_COL}></th>
                            <{if !($cfg.NO_ROBOT_COUNT|default:false)}>
                                <th scope="col" class="lcx-col-num"><{$smarty.const._LCX_HUMAN}></th>
                                <th scope="col" class="lcx-col-num"><{$smarty.const._LCX_ROBOT}></th>
                            <{/if}>
                            <th scope="col" class="lcx-col-num"><{$smarty.const._LCX_COUNT_COL}></th>
                            <th scope="col" class="lcx-col-num"><{$smarty.const._LCX_RATIO_COL}></th>
                        </tr>
                    </thead>
                    <tbody>
                        <{foreach $section.Data as $rec}>
                            <tr>
                                <th scope="row" class="lcx-num"><{$rec.Name}>:00</th>
                                <{if !($cfg.NO_ROBOT_COUNT|default:false)}>
                                    <td class="lcx-col-num lcx-num"><{$rec.FormattedNoRobot|default:0}></td>
                                    <td class="lcx-col-num lcx-num"><{$rec.FormattedRobot|default:0}></td>
                                <{/if}>
                                <td class="lcx-col-num lcx-num"><{$rec.FormattedCount}></td>
                                <td class="lcx-col-num lcx-num"><{$rec.Percent|default:0}>%</td>
                            </tr>
                        <{/foreach}>
                    </tbody>
                </table>
            </div>
        </details>
    <{/if}>
</section>
<{/if}>
