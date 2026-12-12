{*
    top bar: site name, menu, languages and the account links.
    the menu is the category with id 1 (Layouts > Categories); without it, every active page.
*}
{if isset($mainMenu) && $mainMenu}
    {assign var="ztMenu" value=$mainMenu}
{else}
    {assign var="ztMenu" value=[]}
    {foreach from=$zPageTools->zPageGetAll($zContent->language->id, "front") item=page}
        {if $page->id > 1000 && $page->status && !$page->is_product}{$ztMenu[] = $page}{/if}
    {/foreach}
{/if}
{assign var="ztLanguages" value=$zTools->zToolsGetAllLangs(true)}
{assign var="ztLogged" value=isset($zUser) && $zUser}
{* the hero and the footer use them too *}
{assign var="ztMenu" value=$ztMenu scope="global"}
{assign var="ztLanguages" value=$ztLanguages scope="global"}

<header class="zt-header" id="zt-header">
    <div class="zt-bar">
        <a class="zt-brand" href="{$zContent->srcFull["main"]}">
            {if file_exists("{$zContent->src["media"]}/logo.png")}
                <img src="{$zContent->srcFull["media"]}/logo.png" alt="{$z->name|escape}">
            {else}
                <span class="zt-brand-mark" aria-hidden="true">z</span>
                <span class="zt-brand-name">{$z->name|escape}</span>
            {/if}
        </a>

        <nav class="zt-nav" id="zt-nav" aria-label="{zThis z="Menu"}">
            {foreach from=$ztMenu item=page}
                <a href="{$zContent->srcFull["main"]}{$page->url|regex_replace:'/^\//':''}"{if $zPage->id == $page->id} class="zt-active" aria-current="page"{/if}>{$page->name|escape}</a>
            {/foreach}
        </nav>

        <div class="zt-tools">
            <form class="zt-search" role="search" action="{$zContent->base_uri}" method="POST" data-zt-search>
                <i class="fas fa-magnifying-glass"></i>
                <input type="search" name="value" placeholder="{zThis z="Search..."}" autocomplete="off" aria-label="{zThis z="Search..."}">
                <div class="zt-search-results" hidden></div>
            </form>
            {if count($ztLanguages) > 1}
                <div class="zt-langs">
                    {foreach from=$ztLanguages item=l}
                        <a href="{$zContent->srcFull["change_lang_{$l->iso_code}"]}" class="{if $l->id == $zContent->language->id}zt-active{/if}" hreflang="{$l->iso_code}">{$l->iso_code|upper}</a>
                    {/foreach}
                </div>
            {/if}
            {* the account button shows only while membership is on (Preferences > Membership) *}
            {if $z->members == "enabled"}
                {if $ztLogged}
                    <a class="zt-pill zt-pill-account" href="{zPageUrl ID="27"}">
                        <span class="zt-pill-icon">{$zUser->name|regex_replace:'/^\s*(\S).*$/u':'$1'|upper|escape}</span>
                        <span class="zt-hide-sm">{zThis z="My Account"}</span>
                    </a>
                {else}
                    <a class="zt-pill zt-pill-account" href="{zPageUrl ID="22"}">
                        <span class="zt-pill-icon"><i class="far fa-user"></i></span>
                        <span class="zt-hide-sm">{zThis z="Log in"}</span>
                    </a>
                {/if}
            {/if}
            <button type="button" class="zt-burger" aria-controls="zt-nav" aria-expanded="false" aria-label="{zThis z="Menu"}"><i class="fas fa-bars"></i></button>
        </div>
    </div>
</header>
