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
    the default front theme ("rabbit"): a dark night background, a split menu that
    turns into a fixed bar with the site mark in the middle, and a capsule card that
    carries the site mark, the site name and the page name.
    colors and fonts: assets/styles.css (:root), fonts: fonts/stylesheet.css
*}

{extends file="_main.tpl"}

{block name="zBodyClasses"}zRB{/block}

{* the menu: pages of category 1, or every active content page (id > 1000) when that category is empty *}
{if isset($mainMenu) && $mainMenu}
    {assign var="zRBMenu" value=$mainMenu}
{else}
    {assign var="zRBMenu" value=[]}
    {foreach from=$zPageTools->zPageGetAll($zContent->language->id, "front") item=page}
        {if $page->id > 1000 && $page->status}{$zRBMenu[] = $page}{/if}
    {/foreach}
{/if}
{assign var="zRBHalf" value=ceil(count($zRBMenu) / 2)}
{assign var="zRBMark" value=$z->name|regex_replace:'/(\S)\S*\s*/u':'$1'|upper}
{assign var="zRBHasLogo" value=file_exists("{$zContent->src["media"]}/logo.png")}

{block name="zTop" append}
<header id="zRB-menu">
    <nav class="zRB-tabs zRB-left">
        {foreach from=$zRBMenu item=page name=menu}
            {if $smarty.foreach.menu.iteration <= $zRBHalf}
                <a href="{$zContent->srcFull["main"]}{$page->url|regex_replace:'/^\//':''}"{if $zPage->id == $page->id} class="zRB-active"{/if}>.{$page->name|lower}</a>
            {/if}
        {/foreach}
    </nav>
    <a class="zRB-flying" href="{$zContent->srcFull["main"]}">
        {if $zRBHasLogo}<img src="{$zContent->srcFull["media"]}/logo.png" alt="{$z->name}" />{else}{$zRBMark}{/if}
    </a>
    <nav class="zRB-tabs zRB-right">
        {foreach from=$zRBMenu item=page name=menu}
            {if $smarty.foreach.menu.iteration > $zRBHalf}
                <a href="{$zContent->srcFull["main"]}{$page->url|regex_replace:'/^\//':''}"{if $zPage->id == $page->id} class="zRB-active"{/if}>.{$page->name|lower}</a>
            {/if}
        {/foreach}
    </nav>
    <button type="button" class="zRB-burger" aria-label="menu"><b>.menu</b></button>
</header>
{/block}

{block name="zBefore" append}
<section class="zRB-hero">
    <div class="zRB-pill">
        <div class="zRB-pill-up">
            <div class="zRB-circle">
                {if $zRBHasLogo}<img src="{$zContent->srcFull["media"]}/logo.png" alt="{$z->name}" />{else}<span>{$zRBMark}</span>{/if}
            </div>
        </div>
        <div class="zRB-pill-name">{$z->name}.</div>
        <div class="zRB-pill-down">
            <h1>.{$zPage->name|lower}</h1>
            {if $zPage->meta && $zPage->meta !== "" && $zPage->meta !== $z->name}<p>{$zPage->meta}</p>{/if}
        </div>
    </div>
</section>
{/block}

{block name="zContent" append}
<main class="zRB-content">
    {zBlock ID="1"}
</main>
{/block}

{block name="zAfter" append}
<footer class="zRB-footer">
    <div>{$z->name}. © {$smarty.now|date_format:"%Y"}</div>
</footer>
{/block}
