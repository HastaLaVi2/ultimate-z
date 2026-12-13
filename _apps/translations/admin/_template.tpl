{extends file="_main.tpl"}
{block name="zTop" append}<link rel="stylesheet" href="{zLibrary id="simple-datatables" file="assets/style.css"}">{/block}
{block name="zContent"}
<div class="whiteBack rad-big pad-24 text4 zFont-md">
    <h4 class="top-0">{zThis z="Translations"}</h4>
    <p>{zThis z="PHP defaults are preserved. Your changes override them."}</p>
    <div class="z-translation-toolbar">
        <div class="zGroup z-translation-locale">
            <label class="zAddon" for="translation-locale">{zThis z="Language"}</label>
            <select id="translation-locale" class="zSelect">
                {foreach $translationLocales as $code=>$name}<option value="{$code|escape}" {if $code==$translationLocale}selected{/if}>{$name|escape}</option>{/foreach}
            </select>
        </div>
        <button type="button" class="zButton primary" id="translation-new">{zThis z="Add translation"}</button>
        <button type="button" class="zButton secondary" id="translation-reset-all">{zThis z="Restore language defaults"}</button>
    </div>
    {if !empty($translationFlash)}<p role="status">{$zThis->value($translationFlash)|escape}</p>{/if}
    {if !empty($translationError)}<p role="alert">{$translationError|escape}</p>{/if}
</div>
<div class="whiteBack rad-big pad-20 top-20 text4 zFont-md">
    <table class="zTable" id="translation-table" per_page="25" no_sort="4">
        <thead><tr><th>{zThis z="Translation key"}</th><th>{zThis z="Default value"}</th><th>{zThis z="Current value"}</th><th data-z-filter-type="select">{zThis z="Status"}</th><th data-z-filter="off">{zThis z="Edit"}</th></tr></thead>
        <tbody>{foreach $translationRows as $row}<tr>
            <td>{$row.key|escape}</td><td>{$row.default|default:''|escape}</td><td>{$row.value|escape}</td>
            <td>{if $row.custom}{zThis z="Custom translation"}{elseif $row.overridden}{zThis z="Overridden"}{else}{zThis z="Default"}{/if}</td>
            <td><button type="button" class="zButton secondary" data-translation-edit data-key="{$row.key|escape}" data-value="{$row.value|escape}" data-overridden="{if $row.overridden}1{else}0{/if}">{zThis z="Edit"}</button></td>
        </tr>{/foreach}</tbody>
    </table>
</div>
<dialog id="translation-dialog" class="z-translation-dialog text4 zFont-md">
    <div class="z-translation-dialog-header"><h4>{zThis z="Edit translation"}</h4><button type="button" class="z-translation-close" data-translation-close aria-label="{zThis z='Close'}"><i class="fas fa-xmark" aria-hidden="true"></i></button></div>
    <form method="post" action="{$zContent->srcFull['_main']}_admin/translations/?locale={$translationLocale|escape}">
        <input type="hidden" name="token" value="{$translationToken|escape}">
        <label>{zThis z="Translation key"}<input type="text" class="zInput" name="key" id="translation-key" maxlength="190" required></label>
        <label>{zThis z="Current value"}<textarea class="zTextarea" name="value" id="translation-value" rows="5"></textarea></label>
        <p class="zFont-sm text6">{zThis z="Use this key in templates with the zThis tag."}</p>
        <div class="z-translation-actions">
            <button class="zButton primary" type="submit" name="action" value="save">{zThis z="Save"}</button>
            <button class="zButton secondary" type="submit" name="action" value="reset" id="translation-reset">{zThis z="Restore default"}</button>
        </div>
    </form>
</dialog>
<dialog id="translation-reset-dialog" class="z-translation-dialog text4 zFont-md">
    <h4>{zThis z="Restore language defaults"}</h4><p>{zThis z="This removes overrides and custom keys for this language. PHP defaults stay unchanged."}</p>
    <form method="post" action="{$zContent->srcFull['_main']}_admin/translations/?locale={$translationLocale|escape}">
        <input type="hidden" name="token" value="{$translationToken|escape}">
        <div class="z-translation-actions">
            <button type="submit" class="zButton primary" name="action" value="reset-all">{zThis z="Restore defaults"}</button>
            <button type="button" class="zButton secondary" data-translation-close>{zThis z="Cancel"}</button>
        </div>
    </form>
</dialog>
<style>
.z-translation-toolbar { display:flex; align-items:center; flex-wrap:wrap; gap:12px; }.z-translation-toolbar .z-translation-locale { flex:0 1 340px; width:auto; margin:0; }
.z-translation-dialog { width:520px; max-width:calc(100vw - 32px); box-sizing:border-box; max-height:calc(100dvh - 32px); overflow:auto; padding:24px; border:0; border-radius:var(--radiusMiddle); background:white; }
.z-translation-dialog [hidden] { display:none; }
.z-translation-dialog::backdrop { background:var(--modalBack); }
.z-translation-dialog { box-shadow:0 2rem 4rem rgba(0,0,0,.2); }
.z-translation-dialog h4 { margin:0; font-size:var(--zFontLg); }
.z-translation-dialog p { margin:0 0 16px; }
.z-translation-dialog label { display:block; margin-bottom:16px; font-weight:700; color:var(--color4); }
.z-translation-dialog label .zInput, .z-translation-dialog label .zTextarea { display:block; width:100%; box-sizing:border-box; margin-top:8px; font-weight:400; }
.z-translation-dialog-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; }
.z-translation-close { display:flex; align-items:center; justify-content:center; width:40px; height:40px; margin-right:-8px; border:0; border-radius:var(--radiusMiddle); background:none; color:var(--color6); font-size:20px; cursor:pointer; }
.z-translation-close:hover, .z-translation-close:focus-visible { background:var(--color7); color:var(--color4); }
.z-translation-actions { display:flex; flex-wrap:wrap; gap:10px; }
#translation-table td { max-width:340px; overflow-wrap:anywhere; white-space:normal; }
</style>
{/block}
{block name="zBottom" append}
<script>{literal}
function zPageJSTranslations() {
    var dialog=document.getElementById('translation-dialog');
    $("#translation-table").off('click.translations').on('click.translations','[data-translation-edit]',function(){
        $('#translation-key').val(this.getAttribute('data-key')).prop('readOnly',true);$('#translation-value').val(this.getAttribute('data-value'));$('#translation-reset').prop('hidden',this.getAttribute('data-overridden')!=='1');dialog.showModal();
    });
    $('#translation-new').off('click.translations').on('click.translations',function(){$('#translation-key').val('').prop('readOnly',false);$('#translation-value').val('');$('#translation-reset').prop('hidden',true);dialog.showModal();});
    $('[data-translation-close]').off('click.translations').on('click.translations',function(){this.closest('dialog').close();});
    $('#translation-reset-all').off('click.translations').on('click.translations',function(){document.getElementById('translation-reset-dialog').showModal();});
    $('#translation-locale').off('change.translations').on('change.translations',function(){var url=new URL(location.href);url.searchParams.set('locale',this.value);history.pushState({},'',url);updatePage(url.href);});
}
{/literal}</script>
{/block}
