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

{block name="zTop" append}
    <link rel="stylesheet" href="{zLibrary id="simple-datatables" file="assets/style.css"}">
{/block}

{block name="zContent" append}
    <div class="whiteBack rad-big pad-20 zFont-md">
        <div class="width-80 pad-10 top-0 bottom-0 display-none"></div>
        <div class="z-list-head">
            <a href="#modalNewFeature" id="newFeatureClick" class="zButton index-3 primary"><i class="fas fa-plus" aria-hidden="true"></i>{zThis z="New"}</a>
            <h4 class="zFont-lg text4 boldText index-3">{zThis z="Product Features List"}</h4>
        </div>
        <div class="top-20"></div>
        <div class="whiteLoad floatingSpace whiteBack index-2 row-12 widthAll rad-big" style="display:none"></div>
        <div id="featureTable">
            {capture assign=zExtraFilters}[{ldelim}"key":"multiple","label":{$zThis->value("Multiple")|json_encode|raw},"column":0,"type":"boolean","attribute":"data-multi"{rdelim}]{/capture}
            <table data-z-filters="{$zExtraFilters|escape:'html'}" class="zTable" no_sort="4-5">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th data-z-filter-type="number">{zThis z="Sort"}</th>
                        <th>{zThis z="Name"}</th>
                        <th data-z-filter-type="select">{zThis z="Feature Type"}</th>
                        <th data-z-filter="off">{zThis z="Edit"}</th>
                        <th data-z-filter="off">{zThis z="Delete"}</th>
                    </tr>
                </thead>
                <tbody>
                    {$names = array()}
                    {$options = array()}
                    {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
                        {foreach from=$zFeatureTools->zFeatureGetAll($l->id) item=f}
                            {$names[$f->id][$l->id] = $f->name}
                            {$options[$f->id][$l->id] = $f->options}
                        {/foreach}
                    {/foreach}
                    {foreach from=$zFeatureTools->zFeatureGetAll($zContent->language->id) item=fet}
                        <tr>
                            <td><div id="zFeature-{$fet->id}" data-type="{$fet->type}" data-url="{$fet->url}" data-name='{json_encode($names[$fet->id])}'
                                {if $fet->type == "option" || $fet->type == "checklist"} data-options='{json_encode($options[$fet->id])}'{/if}
                                {if $fet->type == "number"} data-number='{json_encode($fet->number)}'{/if}
                                {if $fet->multiple} data-multi='1'{/if}
                                {if $fet->type == "currency"} data-currency='{$fet->currency->name}'{/if}>{$fet->id}</div></td>
                            <td>
                                <select class="zSelect zTableSelect width-80" style="background-color:white">
                                    {foreach from=$zFeatureTools->zFeatureGetAll($zUser->id_lang_closest) key=k item=p}
                                    <option {if $fet->sort == $k+1}selected{/if}>{$k+1}</option>
                                    {/foreach}
                                </select>
                            </td>
                            <td>{$fet->name}</td>
                            <td>{zThis z=ucfirst($fet->type)}</td>
                            <td>
                                <a href="#modalNewFeature" class="zButton featureClick primary">
                                    {zThis z="Edit"}
                                </a>
                            </td>
                            <td>
                                <a href="#modalDeleteFeature" class="zButton featureDeleteClick danger">
                                    {zThis z="Delete"}
                                </a>
                            </td>
                        </tr>
                    {/foreach}
                </tbody>
            </table>
        </div>
    </div>
    {include file="_partials/modal.tpl"
        _mFormId="deleteFeature"
        _mForm=$zContent->base_uri
        _mLabel="DeleteFeature"
        _mHidden="<input id='delete_id_feature' name='id_feature' value=''><input type='hidden' name='form_type' value='delete-feature'>"
        _mTitle={zThis z="Delete Feature"}
        _mContent={zThis z="Are you sure you want to delete this feature?"}
    }
    {include file="_partials/modal.tpl"
    _mSubmit={zThis z="Save"}
    _mForm=$zContent->base_uri
    _mLabel="NewFeature"
    _mFormId="newFeature"
    _mTitle={zThis z="Add New Feature"}
    _mContent="
    <input type='hidden' name='form_type' value='new-feature'>
    <input type='hidden' id='id_feature' name='id_feature' class='inputToClean' value=''>
    <div class='zGroup bottom-20'>
        <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='featureType'>
            {zThis z="Feature Type"}
        </label>
        <select class='zSelect pad-10 top-0 bottom-0' id='featureType' name='featureType'>
            <option disabled>{zThis z="Choose..."}</option>
            <option value='text'>{zThis z="Text"}</option>
            <option value='number'>{zThis z="Number"}</option>
            <option value='currency'>{zThis z="Currency"}</option>
            <option value='option'>{zThis z="Option"}</option>
            <option value='checklist'>{zThis z="Checklist"}</option>
            <option value='date'>{zThis z="Date"}</option>
            <option value='daterange'>{zThis z="Daterange"}</option>
        </select>
    </div>
    <div class='zGroup bottom-20'>
        <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='featureURL'>
            {zThis z="URL value"}
        </label>
        <input id='featureURL' name='featureURL' type='text' class='inputToClean back-white pad-10 top-0 bottom-0 index-1'
                        placeholder='{zThis z="Value"}' autocomplete='off'>
    </div>
    <div class='zGroup bottom-20'>
        <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='change_lang'>
            {zThis z="Select Language"}
        </label>
        <select class='zSelect pad-10 top-0 bottom-0' id='change_lang' name='change_lang' autocomplete='off'>
            <option disabled>{zThis z="Choose..."}</option>

        </select>
    </div>
    <div id='featureValues'>
    {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
        <div data-lang='{$l->id}' class='languageValue-{$l->id} {if $zContent->language->id != $l->id}displayNone{/if}'>
            <div class='zGroup bottom-20'>
                <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='featureValue{$l->id}'>
                    {zThis z="Value"}
                </label>
                <input type='hidden' name='id_lang[]' value='{$l->id}'>
                <input name='value[{$l->id}]' type='text' class='inputToClean back-white pad-10 top-0 bottom-0 index-1'
                        placeholder='{zThis z="Value"}' autocomplete='off' id='featureValue{$l->id}'>
            </div>
        </div>
    {/foreach}
    </div>
    <div class='bottom-20'>
        <input type='checkbox' id='multiple' name='multiple' value='1'>
        <label for='multiple'>{zThis z="Multiple"}</label>
    </div>
    <div id='currencyOption' class='displayNone'>
        <div class='zGroup bottom-20'>
            <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='change_currency'>
                {zThis z="Currency Symbol"}
            </label>
            <select class='zSelect pad-10 top-0 bottom-0' id='change_currency' name='change_currency'>
                <option disabled>{zThis z="Choose..."}</option>
                {foreach from=$zTools->zToolsGetAllCurrencies() item=c}
                    <option value='{$c->name}'>{$c->icon} ({$c->name})</option>
                {/foreach}
            </select>
        </div>
    </div>
    <div class='displayNone' id='numberValueParent'>
        <div class='zGroup bottom-20 maxW-350'>
            <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='numberValue'>
                {zThis z="Value"}
            </label>
            <input name='numberValue[]' type='text' class='inputToClean back-white pad-10 top-0 bottom-0 index-1'
                    placeholder='{zThis z="Value"}' autocomplete='off' id='numberValue'>
            <span class='back7 pad-12 borderForm boldMin-1 boldNoR'>{zThis z="to"}</span>
            <input name='numberValue[]' type='text' class='inputToClean back-white pad-10 top-0 bottom-0 index-1'
                    placeholder='{zThis z="Value"}' autocomplete='off'>
        </div>
    </div>
    <div id='multipleOptions' class='displayNone'>
        <h3 class='bottom-5 thinText'>{zThis z='Options'}</h3>
        <div class='zGroup bottom-20'>
            {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
                <input name='options[{$l->id}][]' type='text' class='inputToClean languageValue-{$l->id} {if $zContent->language->id != $l->id}displayNone{/if}
                    back-white pad-10 top-0 bottom-0 rad-l-4 index-1' placeholder='{zThis z="Option"}' autocomplete='off'>
            {/foreach}
            <div class='multiple back7 borderForm boldMin-1 padTB-10 padLR-20 text6 pointThis index-0'>
                <div class='hollyMid'><i class='fas fa-plus'></i></div>
            </div>
        </div>
    </div>
    "}
{/block}

{block name="zBottom" append}
<script>
    window.zSelectFeature = [];

    function selectChange(element, datatable) {
        var t = $(element);
        var i = t.parent().prev().text();

        window.zSelectFeature.forEach(fruit => {
            var index = window.zSelectFeature.indexOf(fruit);
            if (fruit >= Number(t.val()) && fruit < Number(window.zSelectFeature[i])) {
                window.zSelectFeature[index] = Number(window.zSelectFeature[index])+1;
            } else if (fruit <= Number(t.val()) && fruit > Number(window.zSelectFeature[i])) {
                window.zSelectFeature[index] = Number(window.zSelectFeature[index])-1;
            }
        });

        window.zSelectFeature[i] = t.val();

        ajax_request("POST", "{$zContent->base_uri}", { form_type:"update-sort", id_feature:i, sort:t.val() }, function(data) {
            updateSort(datatable);
        });
    }

    function updateSort(datatable, onstart) {
        if (onstart) {
            datatable.data.data.forEach(child => {
                var id = Number(child[0].text);
                var sort = child[1] && child[1].data[1] ? child[1].data[1].childNodes.find(x => x.attributes && x.attributes.selected == "") : null;
                window.zSelectFeature[id] = sort ? sort.childNodes[0].data : "";
            });
        }
        $(".zTableSelect").each(function() {
            var th = $(this);
            var id = th.parent().prev().text();
            var sort = window.zSelectFeature[id];
            th.val("0");
            th.val(sort);
            datatable.data.data[th.parent().parent().attr("data-index")][1].order = window.zSelectFeature[id];

            var events = $._data(this, "events");
            if (events == null) {
                th.change(function() {
                    selectChange(this, datatable);
                });
            }
        });
    }

    function whichOne(type) {
        var multipleOptions = $("#multipleOptions");
        var currencyOption = $("#currencyOption");
        var numberValueParent =  $("#numberValueParent");

        if (type == "option" || type == "checklist") {
            multipleOptions.removeClass("displayNone");
            currencyOption.addClass("displayNone");
            numberValueParent.addClass("displayNone");
        } else if (type == "currency") {
            multipleOptions.addClass("displayNone");
            currencyOption.removeClass("displayNone");
            numberValueParent.addClass("displayNone");
        } else if (type == "number") {
            multipleOptions.addClass("displayNone");
            currencyOption.addClass("displayNone");
            numberValueParent.removeClass("displayNone");
        } else {
            multipleOptions.addClass("displayNone");
            currencyOption.addClass("displayNone");
            numberValueParent.addClass("displayNone");
        }
    }

    function featurettes(t) {
        window.location.assign("#modalNewFeature");

        $("#newFeatureClick").click();
        var modal = $("#newFeature");
        modal.find(".modal-header h5").text("{zThis z="Edit Feature"}");

        var t = $(t).parent().parent().children().eq(0).children().eq(0);
        var type = t.attr("data-type");
        var multi = t.attr("data-multi");
        var names = JSON.parse(t.attr("data-name"));
        var options = t.attr("data-options") ? JSON.parse(t.attr("data-options")) : null;
        var number = t.attr("data-number") ? JSON.parse(t.attr("data-number")) : null;

        $("#id_feature").val(t.attr("id").replace("zFeature-", ""));
        $("#featureType").val(type);
        $("#featureURL").val(t.attr("data-url"));
        $("#multiple").prop("checked", (multi == "1" ? true : false));
        $("#newFeature input[name='form_type']").val("edit-feature");

        whichOne(type);
        if (type == "option" || type == "checklist") {
            var multipleOptions = $("#multipleOptions");

            {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
                options[{$l->id}].forEach(function(it, id) {
                    var parent = multipleOptions.children().eq(id+1);

                    if (parent.length) {
                        parent.find("input[name='options[{$l->id}][]']").val(it);
                    } else {
                        parent = multipleOptions.children().eq(id);
                        var clone = parent.clone();
                        clone.find("input[name='options[{$l->id}][]']").val(it);
                        clone.find(".fas").removeClass("fa-plus").addClass("fa-minus");
                        clone.find(".multiple").click(function() {
                            $(this).parent().remove();
                        });
                        parent.after(clone);
                    }
                });
            {/foreach}
        } else if (type == "number") {
            var th = $("#numberValueParent");
            th.find("input").eq(0).val(number[0]);
            th.find("input").eq(1).val(number[1]);
        } else if (type == "currency") {
            $("#change_currency").val(t.attr("data-currency"));
        }

        $("[class*='languageValue-']").each(function() {
            var t = $(this);
            var id_lang = t.attr("data-lang");

            t.find("[name^='value']").val(names[id_lang]);
        });
    }

    function clickActions() {
        $(".featureClick").click(function() {
            featurettes(this);
        });
        $(".featureDeleteClick").click(function() {
            var id_feature = $(this).parent().parent().children().eq(0).text();
            $("#delete_id_feature").val(id_feature);
        });
    }

    function featureTable() {
        window.zTables.forEach((item, i) => {
            item.on("datatable.page", function(page) {
                updateSort(item);
                clickActions();
            });
            item.on("datatable.sort", function(column, direction) {
                updateSort(item);
                clickActions();
            });
            updateSort(item, true);
            clickActions();
        });
    }

    function zPageJS() {
        featureTable();

        $(".multiple").click(function() {
            var t = $(this);
            var clone = t.parent().clone();
            clone.find("input").val("");
            clone.find(".fas").removeClass("fa-plus").addClass("fa-minus");
            clone.find(".multiple").click(function() {
                $(this).parent().remove();
            });

            t.parent().parent().append(clone);
        });

        $("#newFeatureClick").click(function() {
            $("#newFeature").find(".modal-header h5").text("{zThis z="Add New Feature"}");
            $("#multiple").prop("checked", false);
            $("#newFeature input.inputToClean").val("");
            $("#newFeature input[name='form_type']").val("new-feature");

            var multi = $("#multipleOptions");
            multi.find("input").val("");
            multi.children().each(function(i) {
                if (i > 1) {
                    $(this).remove();
                }
            });
        });

        $("#change_lang").change(function() {
            var t = $(this);
            var id_lang = t.val();
            $("[class*='languageValue-']").addClass("displayNone");
            $(".languageValue-" + id_lang).removeClass("displayNone");
        });

        $("#featureType").change(function() {
            whichOne($(this).val());
        });

        $(".zForm").submit(function(e) {
            e.preventDefault();

            var form = $(this).clone();
            var post_url = form.attr("action");
            form.find(".zSelect").each(function() {
                var th = $(this);
                th.val($("#"+th.attr("id")).val());
            });
            var post_data = form.serialize();

            ajax_request("POST", post_url, post_data, function(data) {
                window.location.assign("#");

                $(".whiteLoad").fadeIn(400, function() {
                    window.zTables[0].destroy();
                    $("#featureTable").load(window.location.href + " #featureTable > *", function() {
                        zTable();
                        featureTable();
                        $(".whiteLoad").fadeOut();
                    });
                });
            });
        });
    }
</script>
{/block}
