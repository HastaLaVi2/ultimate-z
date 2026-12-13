{*
    the top of a page: its name (the first word bold, like "Discover for yourself") and its description.
    on the home page (id 1001) it is bigger and shows the first menu pages as buttons.
*}
{assign var="ztHome" value=$zPage->id == 1001}
<section class="zt-hero{if $ztHome} zt-hero-home{/if}">
    <div class="zt-hero-inner">
        {if $ztHome}
            <span class="zt-chip">{$z->name|escape}</span>
        {/if}
        <h1 class="zt-title">{$zPage->name|escape|regex_replace:'/^(\S+)/u':'<b>$1</b>'|raw}</h1>
        {if $zPage->meta && $zPage->meta !== "" && $zPage->meta !== $z->name}
            <p class="zt-lead">{$zPage->meta|escape}</p>
        {/if}
        {if $ztHome && isset($ztMenu) && count($ztMenu) > 1}
            <div class="zt-actions">
                {foreach from=$ztMenu item=page name=heroMenu}
                    {if $page->id != 1001 && $smarty.foreach.heroMenu.iteration <= 3}
                        <a class="zButton {if $smarty.foreach.heroMenu.iteration <= 2}primary{else}secondary{/if}" href="{$zContent->srcFull["main"]}{$page->url|regex_replace:'/^\//':''}">{$page->name|escape} <i class="fas fa-arrow-right"></i></a>
                    {/if}
                {/foreach}
            </div>
        {/if}
    </div>
</section>
