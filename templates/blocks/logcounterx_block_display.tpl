<{* 計數器區塊：不綁死前端框架、支援區塊快取；style 已於 Counter::blockData() 跳脫 *}>
<link rel="stylesheet" href="<{$xoops_url}>/modules/logcounterx/css/module.css">
<div class="lcx-counter">
    <{foreach $block.counts as $count}>
        <{if $count.count && ($count.key|default:'') == 'total'}>
            <div class="lcx-counter-hero">
                <span class="lcx-counter-hero-label">
                    <i class="fa-solid fa-chart-line" aria-hidden="true"></i>
                    <span><{$count.label|default:$count.title}></span>
                </span>
                <{if $block.use_char}>
                    <span class="lcx-counter-hero-val lcx-num"<{if $block.style|default:''}> style="<{$block.style}>"<{/if}>><{$count.formatted_count|default:$count.count}></span>
                <{else}>
                    <span class="lcx-counter-digits"><{foreach $count.digits as $digit}><img src="<{$xoops_url}>/modules/logcounterx/images/<{$block.imagedir}><{$digit}>.gif" alt="<{$digit}>" <{$block.imageattr}>><{/foreach}></span>
                <{/if}>
            </div>
        <{/if}>
    <{/foreach}>

    <dl class="lcx-counter-list">
        <{foreach $block.counts as $count}>
            <{if $count.count && ($count.key|default:'') != 'total'}>
                <div class="lcx-counter-item">
                    <dt>
                        <{if $count.key == 'day'}>
                            <i class="fa-regular fa-sun" aria-hidden="true"></i>
                        <{elseif $count.key == 'yesterday'}>
                            <i class="fa-regular fa-calendar-minus" aria-hidden="true"></i>
                        <{elseif $count.key == 'week'}>
                            <i class="fa-regular fa-calendar-days" aria-hidden="true"></i>
                        <{elseif $count.key == 'month'}>
                            <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                        <{elseif $count.key == 'ave'}>
                            <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
                        <{/if}>
                        <span><{$count.label|default:$count.title}></span>
                    </dt>
                    <dd class="lcx-num">
                        <{if $block.use_char}>
                            <span<{if $block.style|default:''}> style="<{$block.style}>"<{/if}>><{$count.formatted_count|default:$count.count}></span>
                        <{else}>
                            <span class="lcx-counter-digits"><{foreach $count.digits as $digit}><img src="<{$xoops_url}>/modules/logcounterx/images/<{$block.imagedir}><{$digit}>.gif" alt="<{$digit}>" <{$block.imageattr}>><{/foreach}></span>
                        <{/if}>
                    </dd>
                </div>
            <{/if}>
        <{/foreach}>
    </dl>

    <div class="lcx-counter-footer">
        <a class="lcx-counter-more" href="<{$xoops_url}>/modules/logcounterx/">
            <i class="fa-solid fa-chart-simple" aria-hidden="true"></i>
            <span><{$smarty.const._LCX_BLK_REPORT}></span>
        </a>
    </div>
</div>
