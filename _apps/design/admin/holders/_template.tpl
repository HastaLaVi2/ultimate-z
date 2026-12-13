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
    <nav>
        <ol class="cleanList">
            <li><a href="{zPageUrl ID="17"}" class="inLine zFont-md">
                <i class="fas fa-caret-left"></i>
                {zPageName ID="17"}
            </a></li>
        </ol>
    </nav>

    <div class="whiteBack rad-big pad-20 zFont-md">
        <div class="width-80 pad-10 top-0 bottom-0 display-none"></div>
        <div class="z-list-head">
            <a href="#modalNewHolder" id="newHolderClick" class="zButton index-3 primary"><i class="fas fa-plus" aria-hidden="true"></i>{zThis z="New"}</a>
            <h4 class="zFont-lg text4 boldText index-3">{zThis z="Holders List"}</h4>
        </div>
        <div class="top-20"></div>
        <div class="whiteLoad floatingSpace whiteBack index-2 row-12 widthAll rad-big" style="display:none"></div>
        <div id="holderTable">
            {capture assign=zExtraFilters}[{ldelim}"key":"partial","label":{$zThis->value("Partial Type")|json_encode|raw},"column":0,"type":"text","attribute":"data-partials"{rdelim}]{/capture}
            <table data-z-filters="{$zExtraFilters|escape:'html'}" class="zTable" no_sort="2-4">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>{zThis z="Name"}</th>
                        <th data-z-filter="off">{zThis z="Edit"}</th>
                        <th data-z-filter="off">{zThis z="Code"}</th>
                        <th data-z-filter="off">{zThis z="Delete"}</th>
                    </tr>
                </thead>
                <tbody>
                    {$names = array()}
                    {$partials = array()}
                    {$options = array()}
                    {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
                        {foreach from=$zTools->zToolsGetAllHolders($l->id) item=h}
                            {$names[$h->id][$l->id] = $h->name}
                            {$partials[$h->id][$l->id] = $h->partials}
                        {/foreach}
                    {/foreach}
                    {foreach from=$zTools->zToolsGetAllHolders($zContent->language->id) item=holder}
                        <tr>
                            <td><div id="zHolder-{$holder->id}" data-name='{str_replace("'", "&#39;", json_encode($names[$holder->id]))}'
                                data-partials='{str_replace("'", "&#39;", json_encode($partials[$holder->id]))}'>{$holder->id}</div></td>
                            <td>{$holder->name}</td>
                            <td>
                                <a href="#modalNewHolder" class="zButton holderClick primary">
                                    {zThis z="Edit"}
                                </a>
                            </td>
                            <td>
                                <a href="{$zContent->srcFull["_main"]}_admin/code/?open=_holders/{$holder->id}/_holder.tpl" target="_blank" rel="noopener"
                                    class="zButton forceLink zHov-zShadow5 primary sweet">
                                    <i class="fas fa-code right-5"></i>{zThis z="Edit Code"}
                                </a>
                            </td>
                            <td>
                                <a href="#modalDeleteHolder" class="zButton holderDeleteClick danger">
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
        _mFormId="deleteHolder"
        _mForm=$zContent->base_uri
        _mLabel="DeleteHolder"
        _mHidden="<input id='delete_id_holder' name='id_holder' value=''><input type='hidden' name='form_type' value='delete-holder'>"
        _mTitle={zThis z="Delete Holder"}
        _mContent={zThis z="Are you sure you want to delete this holder?"}
    }
    {include file="_partials/modal.tpl"
    _mSubmit={zThis z="Save"}
    _mForm=$zContent->base_uri
    _mLabel="NewHolder"
    _mFormId="newHolder"
    _mTitle={zThis z="Add New Holder"}
    _mContent="
    <input type='hidden' name='form_type' value='new-holder'>
    <input type='hidden' id='id_holder' name='id_holder' class='inputToClean' value=''>
    <div class='zGroup bottom-20'>
        <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='change_lang'>
            {zThis z="Select Language"}
        </label>
        <select class='zSelect pad-10 top-0 bottom-0' id='change_lang' name='change_lang' autocomplete='off'>
            <option disabled>{zThis z="Choose..."}</option>

        </select>
    </div>
    <div id='holderValues'>
    {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
        <div class='languageValue-{$l->id} {if $zContent->language->id != $l->id}displayNone{/if}'>
            <div class='zGroup bottom-20'>
                <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='holderValue-{$l->id}'>
                    {zThis z="Name"}
                </label>
                <input type='hidden' name='id_lang[]' value='{$l->id}'>
                <input name='holder_name[{$l->id}]' type='text' class='inputToClean back-white pad-10 top-0 bottom-0 index-1'
                        placeholder='{zThis z="Value"}' autocomplete='off' id='holderValue-{$l->id}' data-lang='{$l->id}'>
            </div>
        </div>
    {/foreach}
    </div>
    <h3 class='bottom-5'>{zThis z="Partials"}</h3>
    <div id='partials'>
        <div id='partial-1' class='left--10 back7 rad-small pad-10 bottom-10' style='width:calc(100% + 20px)'>
            <div class='bottom-20 text6 boldText'>#1</div>
            <div class='floatingTheRight'>
                <div class='top-10 right-10 font-20 pointThis text2 addPartial'>
                    <i class='fas fa-plus'></i>
                </div>
            </div>
            <div class='zGroup bottom-10'>
                <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='partialType-1'>
                    {zThis z="Partial Type"}
                </label>
                <select class='zSelect pad-10 top-0 bottom-0' style='background-color:white' id='partialType-1' name='partial_types[]'>
                    <option disabled>{zThis z="Choose..."}</option>
                    <option value='input'>{zThis z="Input"}</option>
                    <option value='text'>{zThis z="Text"}</option>
                    <option value='image'>{zThis z="Image"}</option>
                    <option value='images'>{zThis z="Images"}</option>
                    <option value='categorylist'>{zThis z="Category List"}</option>
                    <option value='option'>{zThis z="Option"}</option>
                    <option value='link'>{zThis z="Link"}</option>
                    <option value='checklist'>{zThis z="Checklist"}</option>
                    <option value='feature'>{zThis z="Feature"}</option>
                    <option value='featurelist'>{zThis z="Feature List"}</option>
                    <option value='no'>{zThis z="Empty"}</option>
                </select>
            </div>
            <div class='bottom-10'>
            {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
                <div data-lang='{$l->id}' class='languageValue-{$l->id} {if $zContent->language->id != $l->id}displayNone{/if}'>
                    <div class='zGroup'>
                        <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='partial_names{$l->id}-1'>
                            {zThis z="Partial Name"}
                        </label>
                        <input name='partial_names[{$l->id}][]' type='text' class='inputToClean back-white pad-10 top-0 bottom-0 index-1'
                                placeholder='{zThis z="Value"}' autocomplete='off' id='partial_names{$l->id}-1'>
                    </div>
                </div>
            {/foreach}
            </div>
            <div class='multiple_partial bottom-10'>
                <input type='checkbox' name='multiple-1' value='1' id='multiple-1'>
                <label for='multiple-1'>{zThis z="Multiple"}</label>
            </div>
            <div class='option_partial displayNone'>
                <h3 class='bottom-5 top-0 thinText'>{zThis z='Options'}</h3>
                <div class='zGroup bottom-10'>
                    {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
                        <input name='options-1-[{$l->id}][]' type='text' class='inputToClean languageValue-{$l->id} {if $zContent->language->id != $l->id}displayNone{/if}
                            back-white pad-10 top-0 bottom-0 rad-l-4 index-1 option' placeholder='{zThis z="Option"}' autocomplete='off'>
                    {/foreach}
                    <div class='multiply back7 borderForm boldMin-1 padTB-10 padLR-10 text6 pointThis index-0'>
                        <div class='hollyMid'><i class='fas fa-plus'></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    "}
{/block}

{block name="zBottom" append}
<script>
    function whichOne(el, type) {
        var multiple = el.find(".multiple_partial");
        var options =  el.find(".option_partial");

        multiple.addClass("displayNone");
        options.addClass("displayNone");

        if (type == "text" || type == "input" || type == "option") {
            multiple.removeClass("displayNone");
        }
        if (type == "option" || type == "checklist") {
            options.removeClass("displayNone");
        }
    }

    function holderettes(t) {
        window.location.assign("#modalNewHolder");

        $("#newHolderClick").click();
        var modal = $("#newHolder");
        modal.find(".modal-header h5").text("{zThis z="Edit Holder"}");

        var t = $(t).parent().parent().children().eq(0).children().eq(0);
        var names = JSON.parse(t.attr("data-name"));
        var partials = JSON.parse(t.attr("data-partials"));

        $("#id_holder").val(t.attr("id").replace("zHolder-", ""));

        $("#partials").children().each(function(i) {
            if (i > 0) {
                $(this).remove();
            }
        });
        for (let i = 1; i < partials[1].length; i++) {
            $(".addPartial").click();
        }

        {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
            partials[{$l->id}].forEach(function(item, i) {
                $("#partialType-"+(Number(i)+1)).val(item.type).change();
                $("#partial_names{$l->id}-"+(Number(i)+1)).val(item.name);

                if (item.multiple) {
                    $("#multiple-"+(Number(i)+1)).prop("checked", true);
                }

                if (item.options) {
                    {if $l->id == 1}
                    for (let x = 1; x < item.options.length; x++) {
                        $("#partial-"+(Number(i)+1)).find(".multiply:first").click();
                    }
                    {/if}
                    $("[name='options-"+(Number(i)+1)+"-[{$l->id}][]']").each(function(a) {
                        $(this).val(item.options[a]);
                    });
                }
            });
        {/foreach}

        $("[id^='holderValue-']").each(function() {
            var t = $(this);
            var id_lang = t.attr("data-lang");
            t.val(names[id_lang]);
        });
    }

    function clickActions() {
        $(".holderClick").click(function() {
            holderettes(this);
        });
        $(".holderDeleteClick").click(function() {
            var id_holder = $(this).parent().parent().children().eq(0).text();
            $("#delete_id_holder").val(id_holder);
        });
    }

    function holderTable() {
        window.zTables.forEach((item, i) => {
            item.on("datatable.page", function(page) {
                clickActions();
            });
            item.on("datatable.sort", function(column, direction) {
                clickActions();
            });
            clickActions();
        });
    }

    function multiply(el) {
        var t = $(el);
        var clone = t.parent().clone();
        clone.find("input").val("");
        clone.find(".fas").removeClass("fa-plus").addClass("fa-minus");
        clone.find(".multiply").click(function() {
            $(this).parent().remove();
        });

        t.parent().parent().append(clone);
    }

    function zPageJS() {
        holderTable();

        $(".multiply").click(function() {
            multiply(this);
        });

        $("#newHolderClick").click(function() {
            $("#newHolder").find(".modal-header h5").text("{zThis z="Add New Holder"}");
            $("input[id^=multiple-]").prop("checked", false);
            $("#newHolder input.inputToClean").val("");

            $("#partials").children().each(function(i) {
                if (i > 0) {
                    $(this).remove();
                }
            });

            var multi = $("#partial-1").find(".option_partial");
            multi.children().each(function(i) {
                if (i > 1) {
                    $(this).remove();
                }
            });

            $("#partialType-1").val("input");
            $("#partialType-1").change();
        });

        $(".addPartial").click(function() {
            var th = $(this).parent().parent();
            var partial = th.parent().children().last().clone();
            var id = partial.attr("id").split("-");
            var old = id[1]; var neww = Number(id[1]) + 1;

            id[1] = neww;
            partial.attr("id", id.join("-"));

            partial.find("#partialType-" + old).attr("id", "partialType-" + neww);
            partial.find("label[for='partialType-"+old+"']").attr("for", "partialType-" + neww);

            partial.find("input[id^=partial_names]").each(function() {
                var a = $(this);
                var b = a.attr("id").split("-");
                a.attr("id", b[0] + "-" + neww);
                a.prev().attr("for", b[0] + "-" + neww);
            });

            partial.find("#multiple-" + old).attr("id", "multiple-" + neww).attr("name", "multiple-" + neww).prop("checked", false);
            partial.find("label[for='multiple-"+old+"']").attr("for", "multiple-" + neww);

            partial.find(".option").each(function() {
                var a = $(this);
                var b = a.attr("name").split("-");
                a.attr("name", b[0] + "-" + neww + "-" + b[2]);
            });

            var oldText = partial.children().eq(0).text().replace("#", "");
            partial.children().eq(0).text("#" + (Number(oldText)+1));

            var addP = partial.find(".addPartial");
            if (addP.length) {
                addP.addClass("removePartial").removeClass("addPartial");
                addP.find(".fa-plus").addClass("fa-minus").removeClass("fa-plus");
            }

            partial.find("input.inputToClean").val("");

            var multi = partial.find(".option_partial");
            multi.children().each(function(i) {
                if (i > 1) {
                    $(this).remove();
                }
            });
            multi.addClass("displayNone");

            th.parent().append(partial.clone());
            th.parent().children().last().find(".removePartial").click(function() {
                $(this).parent().parent().remove();
            });
            $("#partialType-" + neww).change(function() {
                whichOne($(this).parent().parent(), $(this).val());
            });
            $("#partial-" + neww).find(".multiply").click(function() {
                multiply(this);
            });
        });

        $("#change_lang").change(function() {
            var t = $(this);
            var id_lang = t.val();
            $("[class*='languageValue-']").addClass("displayNone");
            $(".languageValue-" + id_lang).removeClass("displayNone");
        });

        $("#partialType-1").change(function() {
            whichOne($(this).parent().parent(), $(this).val());
        });

        $(".zForm").submit(function(e) {
            e.preventDefault();

            var form = $(this).clone();
            var post_url = form.attr("action");
            form.find(".zSelect").each(function() {
                var th = $(this);
                th.val($("#"+th.attr("id")).val());
            });
            var post_data = form.serializeArray();

            ajax_request("POST", post_url, post_data, function(data) {
                window.location.assign("#");

                $(".whiteLoad").fadeIn(400, function() {
                    window.zTables[0].destroy();
                    $("#holderTable").load(window.location.href + " #holderTable > *", function() {
                        zTable();
                        holderTable();
                        $(".whiteLoad").fadeOut();
                    });
                });
            });
        });
    }
</script>
{/block}
