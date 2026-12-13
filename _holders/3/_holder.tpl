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
    Category List: the pages of a category as colorful tiles.
    option 1 (Dark) / 2 (Light) chooses the style of the tiles.
*}
{if is_object($_1)}
    {assign var="zhPages" value=$_1->zCategoryGetPages($zContent->language->id)}
{else}
    {assign var="zhPages" value=$zPageTools->zPageGetByCategory($_1, $zContent->language->id)}
{/if}
{if $zhPages}
<section class="zh zh-tiles{if $_2 == "2"} zh-light{/if}">
    {foreach from=$zhPages item=page name=tiles}
        {assign var="zhCover" value=$page->zPageGetCoverImage($zContent->language->id)}
        <a class="zh-tile zt-tone-{$smarty.foreach.tiles.index % 5}{if $smarty.foreach.tiles.first} zh-tile-big{/if}" href="{$zContent->srcFull["main"]}{$page->url|regex_replace:"/^\\//":""}">
            {if $zhCover}<img src="{$zContent->srcFull["media"]}/{$zhCover}" alt="" loading="lazy">{/if}
            <span class="zh-tile-name">{$page->name|escape|regex_replace:"/^(\\S+)/u":"<b>$1</b>"|raw}</span>
        </a>
    {/foreach}
</section>
{/if}
