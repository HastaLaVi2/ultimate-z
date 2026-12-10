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

{extends file="_main.tpl"}

{block name="zContent" append}
    <div class="whiteBack rad-15 pad-20 font-16">
        <h4 class="font-19 top-0 text4 boldText">{zThis z="Product Features"}</h4>
        <a href="#modalNewFeature" id="newFeatureClick" class="zButton zHov-zShadow5 primary sweet font-16">
            <i class="fas fa-plus-square right-10"></i>
            {zThis z="Add New Feature"}
        </a>
        <div id="productFeatures" class="top-30">
            {$names = array()}
            {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
                {foreach from=$zTools->zToolsGetFeatures($l->id) item=f}
                    {$names[$f->id][$l->id] = $f->name}
                {/foreach}
            {/foreach}
            {foreach from=$zTools->zToolsGetFeatures($zContent->language->id) item=fet}
                <div class="top-10 zCol-12 padR-45">
                    <div class="featureClick rad-10 back7 pad-10 text2 pointThis" id="{$fet->id}" data-type="{$fet->type}" data-name='{json_encode($names[$fet->id])}'>
                        {$fet->name}
                        <div class="inRight">
                            <label class="" for="page_status">{zThis z=ucfirst($fet->type)}</label>
                        </div>
                    </div>
                    <div class="floatingTheRight top-10">
                        <a href="#modal{$fet->id}" class="zButton rad-10 widthAll zHov-zShadow5 alertBack boldMin-0 color-white font-16">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </div>
                    {include file="{$zContent->src["admin"]}/_partials/modal.tpl"
                        _mFormId="delete-{$fet->id}"
                        _mForm=$zContent->base_uri
                        _mLabel=$fet->id
                        _mHidden="<input name='id_feature' value='{$fet->id}'><input type='hidden' name='form_type' value='delete-feature'>"
                        _mTitle={zThis z="Delete Feature"}
                        _mContent={zThis z="Are you sure you want to delete this feature?"}
                    }
                </div>
            {/foreach}
        </div>
    </div>
    {include file="{$zContent->src.admin}/_partials/modal.tpl"
    _mSubmit={zThis z="Save"}
    _mForm=$zContent->base_uri
    _mLabel="NewFeature"
    _mFormId="newFeature"
    _mTitle={zThis z="Add New Feature"}
    _mContent="
    <input type='hidden' name='form_type' value='new-feature'>
    <input type='hidden' id='id_feature' name='id_feature' value=''>
    <div class='zGroup bottom-20'>
        <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='featureType'>
            {zThis z="Feature Type"}
        </label>
        <select class='zSelect pad-10 top-0 bottom-0' id='featureType' name='featureType'>
            <option disabled>{zThis z="Choose..."}</option>
            <option value='text'>{zThis z="Text"}</option>
            <option value='number'>{zThis z="Number"}</option>
            <option value='option'>{zThis z="Option"}</option>
            <option value='date'>{zThis z="Date"}</option>
        </select>
    </div>
    <div class='zGroup bottom-20'>
        <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='change_lang'>
            {zThis z="Select Language"}
        </label>
        <select class='zSelect pad-10 top-0 bottom-0' id='change_lang' name='change_lang' autocomplete='off'>
            <option disabled>{zThis z="Choose..."}</option>
            {var_dump($zTools->zToolsGetLanguages($zUser->id_lang_closest, true))}
        </select>
    </div>
    {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
        <div id='languageValue-{$l->id}' class='{if $zContent->language->id != $l->id}displayNone{/if}'>
            <div class='zGroup bottom-20'>
                <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='featureValue'>
                    {zThis z="Value"}
                </label>
                <input type='hidden' name='id_lang[]' value='{$l->id}'>
                <input name='value[{$l->id}]' type='text' class='back-white pad-10 top-0 bottom-0 index-1'
                        placeholder='{zThis z="Value"}' autocomplete='off'>
            </div>
        </div>
    {/foreach}
    "}
{/block}

{block name="zBottom" append}
    <script>
    function formSubmit(e, el) {
        e.preventDefault();

        var form = el.clone();
        var post_url = form.attr("action");
        if (form.find("#featureType")) {
            form.find("#featureType").val($("#featureType").val());
        }
        var post_data = form.serialize();

        $.ajax({
            type: "POST",
            url: post_url,
            data: post_data,
            success: function(responseText) {
                window.location.assign("#");
                $("#productFeatures").load(window.location.href + " #productFeatures > *", function() {
                    $("form[id^=delete-]").submit(function(e) {
                        console.log("hey");
                        formSubmit(e, $(this));
                    });
                    $(".featureClick").click(function() {
                        featurettes(this);
                    });
                });
                Toastify({
                    text: responseText,
                    duration: 3000
                }).showToast();
            },
            error: function(responseText) {
                Toastify({
                    text: responseText,
                    duration: 3000,
                    backgroundColor: "#f3616d",
                }).showToast();
            },
        });
    }

    function featurettes(t) {
        window.location.assign("#modalNewFeature");

        var modal = $("#newFeature");
        modal.find(".modal-header h5").text("{zThis z="Edit Feature"}");

        var t = $(t);
        var id = t.attr("id");
        var type = t.attr("data-type");
        var names = JSON.parse(t.attr("data-name"));

        modal.find("#id_feature").val(id);
        modal.find("#featureType").val(type);

        $("[id*='languageValue-']").each(function() {
            var t = $(this);
            var id_lang = t.attr("id").replace("languageValue-", "");

            t.find("[name^='value']").val(names[id_lang]);
        });
    }

    function zPageJS() {
        $(".featureClick").click(function() {
            featurettes(this);
        });
        $("#newFeatureClick").click(function() {
            $("#newFeature").find(".modal-header h5").text("{zThis z="Add New Feature"}");
            $("[name^='value']").val("");
            $("#id_feature").val("");
        });
        $("#change_lang").change(function() {
            var t = $(this);
            var id_lang = t.val();
            $("[id*='languageValue-']").addClass("displayNone");
            $("#languageValue-" + id_lang).removeClass("displayNone");
        });
        $(".zForm").submit(function(e) {
            formSubmit(e, $(this));
        });
    }
    </script>
{/block}