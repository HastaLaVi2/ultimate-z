{extends file="_main.tpl"}
{block name="zContent"}
<div class="whiteBack rad-big pad-32 text4 zFont-md">
    <h3>{zThis z="App Store"}</h3>
    <p>{zThis z="Manage the applications in your admin panel."}</p>
    {if !empty($appError)}<p role="alert">{zThis z=$appError|escape}</p>{/if}
</div>
    <div class="z-app-grid zFont-md text4">
    {foreach $appCatalog as $app}
        <article class="whiteBack rad-big pad-24">
            <h4><i class="{$app.icon|escape}" aria-hidden="true"></i> {zThis z=$app.name}</h4>
            <p>{$app.version|escape} · {if $app.enabled}{zThis z="Enabled"}{else}{zThis z="Disabled"}{/if}</p>
            {if $app.required}
                <span>{zThis z="Required application"}</span>
            {else}
                <form method="post" action="{$zContent->srcFull['_main']}_admin/apps/">
                    <input type="hidden" name="token" value="{$appToken|escape}">
                    <input type="hidden" name="app" value="{$app.id|escape}">
                    <input type="hidden" name="enabled" value="{if $app.enabled}0{else}1{/if}">
                    <button type="submit" class="zButton secondary">{if $app.enabled}{zThis z="Disable"}{else}{zThis z="Enable"}{/if}</button>
                </form>
            {/if}
        </article>
    {/foreach}
    </div>
<style>.z-app-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(230px,1fr)); gap:20px; margin-top:20px; }</style>
{/block}
