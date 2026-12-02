<{* 報表單段卡片。參數：id, icon, full(bool), section（Title／Data，資料已於 Report 跳脫）, kind = bar｜robot｜list｜path, link, percent, note *}>
<{if $section && $section.Title}>
<section id="lcx-<{$id|default:'section'}>" class="lcx-card<{if $full|default:false}> lcx-card--full<{/if}>">
    <header class="lcx-card-head">
        <h4 class="lcx-card-title">
            <i class="<{$icon|default:'fa-solid fa-chart-bar'}>" aria-hidden="true"></i>
            <span><{$section.Title}></span>
            <{if $note|default:''}><span class="lcx-card-note"><{$note}></span><{/if}>
        </h4>
        <{if $kind == 'robot' && !($cfg.NO_ROBOT_COUNT|default:false)}>
            <div class="lcx-legend">
                <span class="lcx-legend-item"><span class="lcx-legend-swatch lcx-legend-swatch--human" aria-hidden="true"></span><{$smarty.const._LCX_HUMAN}></span>
                <span class="lcx-legend-item"><span class="lcx-legend-swatch lcx-legend-swatch--robot" aria-hidden="true"></span><{$smarty.const._LCX_ROBOT}></span>
            </div>
        <{/if}>
    </header>

    <{if !$section.Data}>
        <p class="lcx-empty"><{$smarty.const._LCX_NO_DATA}></p>
    <{else}>
        <ul class="lcx-rows">
            <{foreach $section.Data as $rec}>
                <li class="lcx-row<{if $kind == 'list' || $kind == 'path'}> lcx-row--list<{/if}>">
                    <div class="lcx-row-name">
                        <{if $kind == 'path'}>
                            <span<{if ($rec.ShortName|default:'') != ($rec.Name|default:'')}> title="<{$rec.Name}>"<{/if}>><{$rec.ShortName}></span>
                        <{elseif $link && $rec.Link}>
                            <a href="<{$rec.Link}>" target="_blank" rel="noopener noreferrer" aria-label="<{$smarty.const._LCX_VISIT_URL}> <{$rec.Name}> (<{$smarty.const._LCX_NEW_WINDOW}>)"<{if $kind == 'list' && ($rec.ShortName|default:'') != ($rec.Name|default:'')}> title="<{$rec.Name}>"<{/if}>><{if $kind == 'list'}><{$rec.ShortName}><{else}><{$rec.Name}><{/if}></a>
                        <{elseif $kind == 'list'}>
                            <span<{if ($rec.ShortName|default:'') != ($rec.Name|default:'')}> title="<{$rec.Name}>"<{/if}>><{$rec.ShortName}></span>
                        <{else}>
                            <{$rec.Name}>
                        <{/if}>
                    </div>

                    <{if $kind != 'list' && $kind != 'path'}>
                        <{if $kind == 'robot' && !($cfg.NO_ROBOT_COUNT|default:false)}>
                            <div class="lcx-bar-track" role="progressbar" aria-label="<{$rec.Name}>: <{$smarty.const._LCX_HUMAN}> <{$rec.FormattedNoRobot|default:0}>, <{$smarty.const._LCX_ROBOT}> <{$rec.FormattedRobot|default:0}>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<{$rec.BarPercent|default:0}>">
                                <{if ($rec.NoRobotPercent|default:0) > 0}><div class="lcx-bar-human" style="width: <{$rec.NoRobotPercent}>%;"></div><{/if}>
                                <{if ($rec.RobotPercent|default:0) > 0}><div class="lcx-bar-robot" style="width: <{$rec.RobotPercent}>%;"></div><{/if}>
                            </div>
                        <{else}>
                            <div class="lcx-bar-track" role="progressbar" aria-label="<{$rec.Name}>: <{$rec.FormattedCount}>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<{$rec.BarPercent|default:0}>">
                                <{if ($rec.BarPercent|default:0) > 0}><div class="lcx-bar-human" style="width: <{$rec.BarPercent}>%;"></div><{/if}>
                            </div>
                        <{/if}>
                    <{/if}>

                    <div class="lcx-row-val lcx-num">
                        <{$rec.FormattedCount}><{if $percent}><span class="lcx-row-pct">(<{$rec.Percent|default:0}>%)</span><{/if}>
                    </div>
                </li>
            <{/foreach}>
        </ul>
    <{/if}>
</section>
<{/if}>
