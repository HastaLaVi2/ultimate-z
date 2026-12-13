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
            <a href="#modalNewStatus" id="newStatusClick" class="zButton index-3 primary"><i class="fas fa-plus" aria-hidden="true"></i>{zThis z="New"}</a>
            <h4 class="zFont-lg text4 boldText index-3">{zThis z="Status List"}</h4>
        </div>
        <div class="top-20"></div>
        <div class="whiteLoad floatingSpace whiteBack index-2 row-12 widthAll rad-big" style="display:none"></div>
        <div id="statusTable">
            {capture assign=zExtraFilters}[{ldelim}"key":"available","label":{$zThis->value("Available")|json_encode|raw},"column":2,"type":"boolean","attribute":"data-available"{rdelim}]{/capture}
            <table data-z-filters="{$zExtraFilters|escape:'html'}" class="zTable" no_sort="2-3">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>{zThis z="Name"}</th>
                        <th data-z-filter="off">{zThis z="Edit"}</th>
                        <th data-z-filter="off">{zThis z="Delete"}</th>
                    </tr>
                </thead>
                <tbody>
                    {$names = array()}
                    {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
                        {foreach from=$zTools->zToolsGetAllStatuses($l->id) item=s}
                            {$names[$s->id][$l->id] = $s->name}
                        {/foreach}
                    {/foreach}
                    {foreach from=$zTools->zToolsGetAllStatuses($zContent->language->id) item=status}
                        <tr>
                            <td>{$status->id}</td>
                            <td>{$status->name}</td>
                            <td>
                                <a href="#modalNewStatus" class="zButton statusClick primary"
                                    data-name='{json_encode($names[$status->id])}' id='zStatus-{$status->id}'
                                    data-available='{$status->available}'>
                                    {zThis z="Edit"}
                                </a>
                            </td>
                            <td>
                                <a href="#modalDeleteStatus" class="zButton statusDeleteClick danger">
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
        _mForm=$zContent->base_uri
        _mFormId="deleteStatus"
        _mLabel="DeleteStatus"
        _mHidden="<input id='delete_id_status' name='id_status' value=''><input type='hidden' name='form_type' value='delete-status'>"
        _mTitle={zThis z="Delete Status"}
        _mContent={zThis z="Are you sure you want to delete this status?"}
    }
    {include file="_partials/modal.tpl"
    _mSubmit={zThis z="Save"}
    _mForm=$zContent->base_uri
    _mLabel="NewStatus"
    _mFormId="newStatus"
    _mTitle={zThis z="Add New Status"}
    _mContent="
    <input type='hidden' name='form_type' value='new-status'>
    <input type='hidden' id='id_status' name='id_status' class='inputToClean' value=''>
    <div class='zGroup bottom-20'>
        <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='change_lang'>
            {zThis z="Select Language"}
        </label>
        <select class='zSelect pad-10 top-0 bottom-0' id='change_lang' name='change_lang' autocomplete='off'>
            <option disabled>{zThis z="Choose..."}</option>

        </select>
    </div>
    <div id='statusValues'>
    {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
        <div data-lang='{$l->id}' class='languageValue-{$l->id} {if $zContent->language->id != $l->id}displayNone{/if}'>
            <div class='zGroup bottom-20'>
                <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='statusValue{$l->id}'>
                    {zThis z="Value"}
                </label>
                <input type='hidden' name='id_lang[]' value='{$l->id}'>
                <input name='value[{$l->id}]' type='text' class='inputToClean back-white pad-10 top-0 bottom-0 index-1'
                        placeholder='{zThis z="Value"}' autocomplete='off' id='statusValue{$l->id}'>
            </div>
        </div>
    {/foreach}
    </div>
    <div class='bottom-20 maxW-400'>
        <input type='checkbox' id='available' name='available' value='1'>
        <label for='available'>{zThis z="Check this, if you want your product to be available when its status set to this."}</label>
    </div>
    "}
{/block}

{block name="zBottom" append}
<script>
    function featurettes(el) {
        window.location.assign("#modalNewStatus");

        $("#newStatusClick").click();
        var modal = $("#newStatus");
        modal.find(".modal-header h5").text("{zThis z="Edit Status"}");

        var ths = $(el);
        var names = JSON.parse(ths.attr("data-name"));
        var available = ths.attr("data-available");

        $("#id_status").val(ths.attr("id").replace("zStatus-", ""));
        $("#newStatus input[name='form_type']").val("edit-status");
        $("#available").prop("checked", (available == "1") ? true : false);

        $("[class*='languageValue-']").each(function() {
            var t = $(this);
            var id_lang = t.attr("data-lang");

            t.find("[name^='value']").val(names[id_lang]);
        });
    }

    function clickActions() {
        $(".statusClick").click(function() {
            featurettes(this);
        });
        $(".statusDeleteClick").click(function() {
            var id_status = $(this).parent().parent().children().eq(0).text();
            $("#delete_id_status").val(id_status);
        });
    }

    function statusTable() {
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

    function zPageJS() {
        statusTable();

        $("#newStatusClick").click(function() {
            $("#newStatus").find(".modal-header h5").text("{zThis z="Add New Status"}");
            $("#newStatus input.inputToClean").val("");
            $("#newStatus input[name='form_type']").val("new-status");
            $("#available").prop("checked", false);
        });

        $("#change_lang").change(function() {
            var t = $(this);
            var id_lang = t.val();
            $("[class*='languageValue-']").addClass("displayNone");
            $(".languageValue-" + id_lang).removeClass("displayNone");
        });

        $(".zForm").submit(function(e) {
            e.preventDefault();

            var form = $(this).clone();
            var post_url = form.attr("action");
            var post_data = form.serialize();

            ajax_request("POST", post_url, post_data, function(data) {
                window.location.assign("#");
                $(".whiteLoad").fadeIn(400, function() {
                    window.zTables[0].destroy();
                    $("#statusTable").load(window.location.href + " #statusTable > *", function() {
                        zTable();
                        statusTable();
                        $(".whiteLoad").fadeOut();
                    });
                });
            });
        });
    }
</script>
{/block}
