{* bottom of every page: site name, menu, languages *}
<footer class="zt-footer">
    <div class="zt-footer-inner">
        <div class="zt-footer-brand">
            <b>{$z->name|escape}</b>
            <span>&copy; {$smarty.now|date_format:"%Y"}</span>
        </div>
        {if isset($ztMenu) && $ztMenu}
            <nav class="zt-footer-nav" aria-label="{zThis z="Menu"}">
                {foreach from=$ztMenu item=page}
                    <a href="{$zContent->srcFull["main"]}{$page->url|regex_replace:'/^\//':''}">{$page->name|escape}</a>
                {/foreach}
            </nav>
        {/if}
        {if isset($ztLanguages) && count($ztLanguages) > 1}
            <div class="zt-langs">
                {foreach from=$ztLanguages item=l}
                    <a href="{$zContent->srcFull["change_lang_{$l->iso_code}"]}" class="{if $l->id == $zContent->language->id}zt-active{/if}" hreflang="{$l->iso_code}">{$l->name|escape}</a>
                {/foreach}
            </div>
        {/if}
    </div>
</footer>
