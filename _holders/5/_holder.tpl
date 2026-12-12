{**
 * Copyright since 2021 the ultimate z and Contributors
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/OSL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@theultimatez.com so we can send you a copy immediately.
 *
 *}

{*
    Slider: pictures that slide (owl carousel).
    option 1 (Small) shows three at a time on wide screens, 2 (Big) shows one.
*}
{assign var="zhImages" value=(is_array($_1)) ? $_1 : []}
{if !is_array($_1) && $_1}{$zhImages[] = $_1}{/if}
{assign var="zhId" value="zh-slider-{$zPage->id}-{$zHolder->id_page_holder}"}
{if $zhImages}
<section class="zh zh-slider">
    <div id="{$zhId}" class="owl-carousel owl-theme">
        {foreach from=$zhImages item=image}
            {if $image}<div class="zh-slide"><img src="{$zContent->srcFull["media"]}/uploads/{$zPage->id}/{$image|escape:"url"}" alt="" loading="lazy"></div>{/if}
        {/foreach}
    </div>
    <script>
    $(window).on("load", function() {
        if (!$.fn.owlCarousel) { return; }
        $("#{$zhId}").owlCarousel({
            loop: {if count($zhImages) > 1}true{else}false{/if},
            nav: true,
            dots: true,
            margin: 16,
            autoHeight: true,
            responsive: { 0: { items: 1 }, 900: { items: {if $_2 == "1"}3{else}1{/if} } }
        });
    });
    </script>
</section>
{/if}
