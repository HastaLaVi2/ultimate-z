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

{* Image: one picture or an mp4 video *}
{assign var="zhFile" value=(is_array($_1)) ? $_1[0] : $_1}
{if $zhFile}
<section class="zh zh-media">
    {if $zhFile|regex_replace:"/^.*\\./":"" == "mp4"}
        <video preload="auto" muted autoplay loop playsinline>
            <source src="{$zContent->srcFull["media"]}/uploads/{$zPage->id}/{$zhFile|escape:"url"}" type="video/mp4">
        </video>
    {else}
        <img src="{$zContent->srcFull["media"]}/uploads/{$zPage->id}/{$zhFile|escape:"url"}" alt="" loading="lazy">
    {/if}
</section>
{/if}
