<div id="zSidebar" class="toggle-sidebar width-320 heightAll animSlow index-100 colTop fixed pad-20">
    <div class="pad-32 row-12 weight-900 whiteBack rad-big no zMob1200-zShadow hideScroll z-app-sidebar">
        {include file="_partials/logo.tpl"}
        <nav class="top-40 z-app-scroll" aria-label="{zThis z='Applications'}">
            <ul class="cleanList zFont-md">
                {foreach $zAppMenu as $app}
                    {if $app.id != 'app-store'}
                    <li class="top-0_5rem padTB-5">
                        <a href="{$zContent->srcFull['_main']}{$app.entry|ltrim:'/'}/"
                           class="pad-13 rad-mid blockThis {$zTools->zToolsSideColor($app.pages, $zPage->id)}{if !empty($app.standalone)} forceLink{/if}"
                           {if !empty($app.standalone)}target="_blank" rel="noopener"{/if}>
                            <i class="{$app.icon|escape} {$zTools->zToolsSideIconColor($app.pages, $zPage->id)}" aria-hidden="true"></i>
                            <span class="padL-15">{zThis z=$app.name}</span>
                        </a>
                        {if !empty($app.children)}
                        <ul class="cleanList zFont-xs padL-2rem left-2rem">
                            {foreach $app.children as $pageId}
                            <li><a href="{zPageUrl ID=$pageId}" class="{$zTools->zToolsSideLinkItem([$pageId], $zPage->id)}">{zPageName ID=$pageId}</a></li>
                            {/foreach}
                        </ul>
                        {/if}
                    </li>
                    {/if}
                {/foreach}
                {foreach from=$zArea.Menu item=child}{$child}{/foreach}
            </ul>
        </nav>
        {foreach $zAppMenu as $app}
            {if $app.id == 'app-store'}
            <a href="{$zContent->srcFull['_main']}_admin/apps/" class="pad-13 rad-mid blockThis {$zTools->zToolsSideColor([36], $zPage->id)}">
                <i class="fas fa-store" aria-hidden="true"></i><span class="padL-15">{zThis z="App Store"}</span>
            </a>
            {/if}
        {/foreach}
    </div>
    <div class="text5 font-25 floatingTheRight pad-32 displayNone zMob1200-no">
        <i class="button-sidebar-in pointThis fas fa-times"></i>
    </div>
</div>
<style>
#zSidebar .z-app-sidebar { display:flex; flex-direction:column; height:calc(100vh - 40px); }
#zSidebar .z-app-scroll { flex:1; min-height:0; overflow-y:auto; overflow-x:hidden; }
</style>
<script>
    function sidebarBtn() {
        if ($(window).width() < 1200) {
            $(".toggle-sidebar").css("margin-left", "-320px");
        } else {
            $(".toggle-sidebar").css("margin-left", "0");
        }
    }

    $(document).ready(function() {
        sidebarBtn();
        $(".button-sidebar").click(function() {
            $(".toggle-sidebar").css("margin-left", "0");
        });

        $(".button-sidebar-in").click(function() {
            $(".toggle-sidebar").css("margin-left", "-320px");
        });
    });

    $(window).resize(function() {
        sidebarBtn();
    });
</script>