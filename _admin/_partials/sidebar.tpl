{* the application of this page; a shared page (the page editor) belongs to "products" for a product *}
{$activeApp = null}
{foreach $zAppMenu as $app}
    {if (!empty($zActiveApp) && $app.id == $zActiveApp) || (empty($zActiveApp) && in_array($zPage->id, $app.pages))}{$activeApp = $app}{/if}
{/foreach}
{$activeAppId = ($activeApp) ? $activeApp.id : ""}
{$hasSubnav = $activeApp && !empty($activeApp.children)}
<div id="zSidebar" class="z-sidebar-shell{if $hasSubnav} z-sidebar-split{/if}" data-split="{if $hasSubnav}1{else}0{/if}">
    <div class="z-primary-sidebar whiteBack rad-big">
        <a class="z-sidebar-monogram" href="{zPageUrl ID=1}" aria-label="ultimate Z">Z</a>
        <div class="z-sidebar-brand">{include file="_partials/logo.tpl"}</div>
        <nav class="z-app-scroll" aria-label="{zThis z='Applications'}">
            <ul class="cleanList zFont-md">
                {foreach $zAppMenu as $app}
                    {if $app.id != 'app-store'}
                    <li class="top-0_5rem padTB-5">
                        <a data-z-app="{$app.id|escape}" href="{$zContent->srcFull['_main']}{$app.entry|ltrim:'/'}/"
                           aria-label="{$zThis->value($app.name)|escape}" title="{$zThis->value($app.name)|escape}"
                           class="z-app-link pad-13 rad-mid blockThis {if $app.id == $activeAppId}back5 color-white{else}zHov-grayBack1 animSlow text4{/if}{if !empty($app.standalone)} forceLink{/if}"
                           {if $app.id == $activeAppId}aria-current="page"{/if}
                           {if !empty($app.standalone)}target="_blank" rel="noopener"{/if}>
                            <i class="{$app.icon|escape} {if $app.id == $activeAppId}whiteText{else}text6{/if}" aria-hidden="true"></i>
                            <span class="z-app-label padL-15">{$zThis->value($app.name)|escape}</span>
                        </a>
                    </li>
                    {/if}
                {/foreach}
                {foreach from=$zArea.Menu item=child}{$child|raw}{/foreach}
                {* the last app of the list, not a fixed button: it shows when the list is scrolled down *}
                {foreach $zAppMenu as $app}
                    {if $app.id == 'app-store'}
                    <li class="top-0_5rem padTB-5">
                        <a data-z-app="app-store" href="{$zContent->srcFull['_main']}_admin/apps/"
                           aria-label="{zThis z='App Store'}" title="{zThis z='App Store'}"
                           class="z-app-link pad-13 rad-mid blockThis {$zTools->zToolsSideColor([36], $zPage->id)}"
                           {if $zPage->id == 36}aria-current="page"{/if}>
                            <i class="fas fa-store {$zTools->zToolsSideIconColor([36], $zPage->id)}" aria-hidden="true"></i><span class="z-app-label padL-15">{zThis z="App Store"}</span>
                        </a>
                    </li>
                    {/if}
                {/foreach}
            </ul>
        </nav>
    </div>
    <nav class="z-secondary-sidebar whiteBack rad-big zFont-md{if !$hasSubnav} is-empty{/if}" {if $hasSubnav}aria-label="{$zThis->value($activeApp.name)|escape}"{else}aria-hidden="true"{/if}>
    {if $hasSubnav}
        <h4 class="zFont-lg text4">{$zThis->value($activeApp.name)|escape}</h4>
        {if !in_array($activeApp.entry, ['/_admin/preferences', '/_admin/e-commerce/orders', '/_admin/advanced/database'])}
        <a href="{$zContent->srcFull['_main']}{$activeApp.entry|ltrim:'/'}/" class="z-section-link {$zTools->zToolsSideColor([$activeApp.pages[0]], $zPage->id)}">{zThis z='Overview'}</a>
        {/if}
        {foreach $activeApp.children as $pageId}
        {$sectionPages = [$pageId]}
        {if $activeApp.id == 'ecommerce' && $pageId == 25}{$sectionPages = [25,30]}{/if}
        {if $activeApp.id == 'developer' && $pageId == 13}{$sectionPages = [13,14]}{/if}
        <a href="{zPageUrl ID=$pageId}" class="z-section-link {$zTools->zToolsSideColor($sectionPages, $zPage->id)}" {if in_array($zPage->id, $sectionPages)}aria-current="page"{/if}>
            {if $activeApp.id == 'preferences' && $pageId == 10}{zThis z='Site Settings'}{else}{zPageName ID=$pageId}{/if}
        </a>
        {/foreach}
    {/if}
    </nav>
    <button type="button" class="z-sidebar-close button-sidebar-in" aria-label="{zThis z='Close'}"><i class="fas fa-times" aria-hidden="true"></i></button>
</div>
