{extends file="_main.tpl"}
{block name="zContent"}
<div class="whiteBack rad-big pad-32 text4 zFont-md">
    <h3>{zThis z="App Store"}</h3>
    <p>{zThis z="Manage the applications in your admin panel."}</p>
    {if !empty($appFlash)}<p role="status">{zThis z=$appFlash}</p>{/if}
    <form method="post" enctype="multipart/form-data" action="{$zContent->srcFull['_main']}_admin/apps/" class="z-app-upload">
        <input type="hidden" name="token" value="{$appToken|escape}">
        <input type="hidden" name="action" value="upload">
        <label for="app-package">{zThis z='Application ZIP'}</label>
        <input id="app-package" type="file" name="app_package" accept=".zip,application/zip" required>
        <p class="zAlert z-app-warning">{zThis z="An application runs its own PHP code with the full rights of your site: it can read and change every page, user and order. Its code is not signed or checked. Install only applications whose author you trust."}</p>
        <label class="z-app-trust"><input type="checkbox" class="zCheckbox" name="trust" value="1" required> {zThis z="I trust the author of this application"}</label>
        <button class="zButton primary" type="submit">{zThis z='Install Application'}</button>
    </form>
    <div class="z-app-filters top-20" role="group" aria-label="{zThis z='Filter applications'}">
        <button type="button" class="zButton primary" data-app-filter="all" aria-pressed="true">{zThis z='All'} ({$appCounts.all})</button>
        <button type="button" class="zButton secondary" data-app-filter="application" aria-pressed="false">{zThis z='Applications'} ({$appCounts.application})</button>
        <button type="button" class="zButton secondary" data-app-filter="library" aria-pressed="false">{zThis z='Libraries'} ({$appCounts.library})</button>
    </div>
    {if !empty($appError)}<p role="alert">{zThis z=$appError|escape}</p>{/if}
</div>
    <div class="z-app-grid zFont-md text4">
    {foreach $appCatalog as $app}
        <article class="z-app-card whiteBack rad-big pad-24" data-app-type="{$app.type|escape}">
            <h4><i class="{$app.icon|escape}" aria-hidden="true"></i> {$zThis->value($app.name)|escape}</h4>
            <p>{if $app.type == 'library'}{zThis z='Library'}{else}{zThis z='Application'}{/if} · {$zThis->value($app.version)|escape} · {if $app.enabled}{zThis z="Enabled"}{else}{zThis z="Disabled"}{/if}</p>
            {if !empty($app.platform)}<p class="zFont-sm text6">{$app.platform|escape}</p>{/if}
            {if !empty($app.license)}<p class="zFont-xs text6">{$app.license|escape}</p>{/if}
            {if !empty($app.core_library)}
                <span>{zThis z='Core library'}</span>
            {elseif $app.required}
                <span>{zThis z="Required application"}</span>
            {elseif !empty($app.off_by_setting)}
                <span class="zFont-sm text6">{zThis z="Off while e-commerce is off in Preferences"}</span>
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
<style>.z-app-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(230px,1fr)); gap:20px; margin-top:20px; }.z-app-upload { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }.z-app-warning { flex-basis:100%; margin:4px 0 0; font-weight:600; }.z-app-trust { display:flex; align-items:center; gap:8px; cursor:pointer; }.z-app-trust .zCheckbox { margin:0; }
</style>
{/block}

{block name="zBottom" append}
<script>
function zPageJSAppCatalog() {
    $("[data-app-filter]").off("click.appCatalog").on("click.appCatalog", function() {
        var type = $(this).attr("data-app-filter");
        $(".z-app-card").each(function() {
            $(this).toggle(type === "all" || $(this).attr("data-app-type") === type);
        });
        $("[data-app-filter]").attr("aria-pressed", "false").removeClass("primary").addClass("secondary");
        $(this).attr("aria-pressed", "true").removeClass("secondary").addClass("primary");
    });
}
</script>
{/block}
