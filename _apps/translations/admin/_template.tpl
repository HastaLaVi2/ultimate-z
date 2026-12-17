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
<div class="zModal" id="translation-dialog" role="dialog" aria-modal="true">
    <div class="zCancel"></div>
    <div class="zModalContent rad-big" style="width:min(520px,92vw)">
        <form class="pad-20 z-translation-dialog" method="post" action="{$zContent->srcFull['_main']}_admin/translations/?locale={$translationLocale|escape}">
            <div class="modal-header bg-primary"><h5 class="top-0 bottom-0 zFont-lg">{zThis z="Edit translation"}</h5></div>
            <div class="zInside gray2 zFont-sm padTB-20">
                <input type="hidden" name="token" value="{$translationToken|escape}">
                <label>{zThis z="Translation key"}<input type="text" class="zInput" name="key" id="translation-key" maxlength="190" required></label>
                <label>{zThis z="Current value"}<textarea class="zTextarea" name="value" id="translation-value" rows="5"></textarea></label>
                <p class="zFont-sm text6">{zThis z="Use this key in templates with the zThis tag."}</p>
            </div>
            <div class="rightText">
                <span class="zButton pointThis boldText backTrans boldMin-0 zFont-md" data-zmodal-close>{zThis z="Close"}</span>
                <button class="zButton secondary" type="submit" name="action" value="reset" id="translation-reset">{zThis z="Restore default"}</button>
                <button class="zButton primary" type="submit" name="action" value="save">{zThis z="Save"}</button>
            </div>
        </form>
    </div>
</div>
<div class="zModal" id="translation-reset-dialog" role="dialog" aria-modal="true">
    <div class="zCancel"></div>
    <div class="zModalContent rad-big" style="width:min(480px,92vw)">
        <form class="pad-20 z-translation-dialog" method="post" action="{$zContent->srcFull['_main']}_admin/translations/?locale={$translationLocale|escape}">
            <div class="modal-header bg-primary"><h5 class="top-0 bottom-0 zFont-lg">{zThis z="Restore language defaults"}</h5></div>
            <div class="zInside gray2 zFont-sm padTB-20">
                <input type="hidden" name="token" value="{$translationToken|escape}">
                {zThis z="This removes overrides and custom keys for this language. PHP defaults stay unchanged."}
            </div>
            <div class="rightText">
                <span class="zButton pointThis boldText backTrans boldMin-0 zFont-md" data-zmodal-close>{zThis z="Cancel"}</span>
                <button type="submit" class="zButton primary" name="action" value="reset-all">{zThis z="Restore defaults"}</button>
            </div>
        </form>
    </div>
</div>
<style>
.z-translation-toolbar { display:flex; align-items:center; flex-wrap:wrap; gap:12px; }.z-translation-toolbar .z-translation-locale { flex:0 1 340px; width:auto; margin:0; }
.z-translation-dialog [hidden] { display:none; }
.z-translation-dialog label { display:block; margin-bottom:16px; font-weight:700; color:var(--color4); }
.z-translation-dialog label .zInput, .z-translation-dialog label .zTextarea { display:block; width:100%; box-sizing:border-box; margin-top:8px; font-weight:400; }
#translation-table td { max-width:340px; overflow-wrap:anywhere; white-space:normal; }
</style>
{/block}
{block name="zBottom" append}
<script>{literal}
function zPageJSTranslations() {
    var dialog=document.getElementById('translation-dialog');
    $("#translation-table").off('click.translations').on('click.translations','[data-translation-edit]',function(){
        $('#translation-key').val(this.getAttribute('data-key')).prop('readOnly',true);$('#translation-value').val(this.getAttribute('data-value'));$('#translation-reset').prop('hidden',this.getAttribute('data-overridden')!=='1');zModal.show(dialog);
    });
    $('#translation-new').off('click.translations').on('click.translations',function(){$('#translation-key').val('').prop('readOnly',false);$('#translation-value').val('');$('#translation-reset').prop('hidden',true);zModal.show(dialog);});
    $('#translation-reset-all').off('click.translations').on('click.translations',function(){zModal.show(document.getElementById('translation-reset-dialog'));});
    $('#translation-locale').off('change.translations').on('change.translations',function(){var url=new URL(location.href);url.searchParams.set('locale',this.value);history.pushState({},'',url);updatePage(url.href);});
}
{/literal}</script>
{/block}
