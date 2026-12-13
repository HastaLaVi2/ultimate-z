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
    <div class="col-12">
        <div class="whiteBack rad-big pad-20 zFont-md">
            <div class="z-list-head">
                {* the products list extends this template: it changes the title and opens a new product *}
                <a href="{$zContent->srcFull["_main"]}_admin/layouts/pages/create/{block name="zPageListNewQuery"}{/block}" class="zButton index-3 zHov-zShadow5 primary sweet zFont-md"><i class="fas fa-plus" aria-hidden="true"></i>{zThis z="New"}</a>
                <h4 class="zFont-lg text4 boldText index-3">{block name="zPageListTitle"}{zThis z="Page List"}{/block}</h4>
            </div>
            <div class="top-20"></div>
            <div class="whiteLoad floatingSpace whiteBack index-2 row-12 widthAll rad-big" style="display:none"></div>
            <div id="pagesTable">
                <style>#pagesTable .remove_data { display: none; }</style>
                <table class="zTable" no_sort="7-8" data-z-filters='{$pageFilterFields|json_encode|escape:"html"}'>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th data-z-filter-type="number">{zThis z="Sort"}</th>
                            <th>{zThis z="Name"}</th>
                            <th data-z-filter-type="select">{zThis z="Template"}</th>
                            <th data-z-filter="off" data-z-col="optional" data-z-col-default="hidden">{zThis z="Address"}</th>
                            <th data-z-filter="off" data-z-col="optional" data-z-col-default="hidden">{zThis z="Status"}</th>
                            <th data-z-filter="off" data-z-col="optional" data-z-col-default="hidden">{zThis z="Created"}</th>
                            <th data-z-filter="off" data-z-col="fixed">{zThis z="Edit"}</th>
                            <th data-z-filter="off">{zThis z="Delete"}</th>
                        </tr>
                    </thead>
                    <tbody>
                        {foreach from=$allPages item=page}
                            <tr>
                                <td><span data-z-categories="{$page.category_ids|escape}" data-z-status="{$page.status}" data-z-created="{$page.creation_date|escape}">{$page["id_page"]-1000}</span></td>
                                <td>
                                    <span class="remove_data" data-z-filter-value="{$page["sort"]}">{$page["sort"]}</span>
                                    <div class="zGroup" style="width:100px">
                                        <input class="zInput width-80" style="background-color:white" value="{$page["sort"]}" type="text" onblur="validateInput()">
                                        <div class="back7 borderForm boldMin-1 text6 centerText" for="sort_cat">
                                            <div class="borderForm boldMin-1 boldNoL boldNoR boldNoT padLR-5 pointThis plus_sort">+</div>
                                            <div class="padLR-5 pointThis minus_sort">-</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span data-z-filter-value="{$page["page_name"]|escape}">{$page["page_name"]}</span> <br><small><a href="{zPageUrl ID=$page["id_page"]}" target="_blank">({zThis z="View Page"})</a></small></td>
                                <td>{$page["template_name"]}</td>
                                <td>{$page["url"]}</td>
                                <td>{if $page["status"] == 1}{zThis z="Enabled"}{else}{zThis z="Disabled"}{/if}</td>
                                <td>{$page["creation_date"]}</td>
                                <td>
                                    <a href="{$zContent->srcFull["_main"]}_admin/layouts/pages/edit/index.php?id_page={$page["id_page"]}" class="zButton zHov-zShadow5 primary sweet">
                                        {zThis z="Edit"}
                                    </a>
                                </td>
                                <td>
                                    {if $page["id_page"] !== "1001"}
                                        <a href="#modalDeletePage" class="zButton pageDeleteClick danger">
                                            {zThis z="Delete"}
                                        </a>
                                    {/if}
                                </td>
                            </tr>
                        {/foreach}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {include file="_partials/modal.tpl"
        _mForm=$zContent->base_uri
        _mFormId="deletePage"
        _mLabel="DeletePage"
        _mHidden="<input id='delete_id_page' name='id_page' value=''>"
        _mTitle={zThis z="Delete Page"}
        _mContent={zThis z="Are you sure you want to delete this page?"}
    }
{/block}

{block name="zBottom" append}
    <script>
        function validateInput() {
            $("#pagesTable .zInput").each(function() {
                // Get the input value
                var inputValue = this.value;

                // Check if the input is a positive integer
                if (/^[1-9]\d*$/.test(inputValue)) {
                } else {
                    // Clear the input field
                    this.value = '';
                }
            });
        }

        window.zSelect = [];
        function selectChange(element, datatable) {
            var t = $(element);
            var i = t.parent().parent().prev().text();
            
            window.zSelect.forEach(fruit => {
                var index = window.zSelect.indexOf(fruit);
                if (fruit >= Number(t.val()) && fruit < Number(window.zSelect[i])) {
                    window.zSelect[index] = Number(window.zSelect[index])+1;
                } else if (fruit <= Number(t.val()) && fruit > Number(window.zSelect[i])) {
                    window.zSelect[index] = Number(window.zSelect[index])-1;
                }
            });
            
            window.zSelect[i] = t.val();
            
            if (Number(t.val()) > 0 && Number(t.val()) <= Number("{$allPagesCount}")) {
                ajax_request("POST", "{$zContent->base_uri}", { id_page:Number(i)+1000, sort:t.val() }, function(data) {
                    $(".whiteLoad").fadeIn(400, function() {
                        window.zTables[0].destroy();
                        $("#pagesTable").load(window.location.href + " #pagesTable > *", {}, function() {
                            zTable();
                            pageTable();
                            $(".whiteLoad").fadeOut();
                            updateSort();
                        });
                    });
                });
            }
        }

        function updateSort() {
            $(".remove_data").css("display", "none");

            $("#pagesTable .zInput").each(function() {
                var th = $(this);

                var events = $._data(this, "events");
                if (events == null) {
                    var next = th.next();
                    // plus
                    next.children().eq(0).click(function() {
                        var input = $(this).parent().prev();
                        if (Number(input.val())+1 <= Number("{$allPagesCount}")) {
                            input.val(Number(input.val())+1);
                            selectChange(input[0]);
                        }
                    });
                    // minus
                    next.children().eq(1).click(function() {
                        var input = $(this).parent().prev();
                        if (Number(input.val())-1 > 0) {
                            input.val(Number(input.val())-1);
                            selectChange(input[0]);
                        }
                    });
                    th.change(function() {
                        selectChange(this);
                    });
                }
            });
        }

        function deleteClick() {
            $(".pageDeleteClick").click(function() {
                var id_page = $(this).parent().parent().children().eq(0).text();
                $("#delete_id_page").val(Number(id_page)+1000);
            });
        }

        function pageTable() {
            window.zTables.forEach((item, i) => {
                item.on("datatable.perpage", function(column, direction) {
                    updateSort();
                });
                item.on("datatable.page", function(page) {
                    updateSort();
                    $(".zTable").find("a").off("click").click(magicLinks);
                    deleteClick();
                });
                item.on("datatable.sort", function(column, direction) {
                    updateSort();
                    $(".zTable").find("a").off("click").click(magicLinks);
                    deleteClick();
                });
                // searching and filtering draw the rows again: bind them again
                item.on("datatable.search", function() {
                    updateSort();
                    $(".zTable").find("a").off("click").click(magicLinks);
                    deleteClick();
                });
                updateSort();
                deleteClick();
            });
        }

        function zPageJS() {
            pageTable();

            // delete form functions
            $(".zForm").submit(function(e) {
                e.preventDefault();

                window.location.assign("#");
                var form = $(this).clone();
                var post_url = form.attr("action");
                var post_data = form.serialize();
            
                ajax_request("POST", post_url, post_data, function(data) {
                    $(".whiteLoad").fadeIn(400, function() {
                        window.zTables[0].destroy();
                        $("#pagesTable").load(window.location.href + " #pagesTable > *", function() {
                            zTable();
                            pageTable();
                            $(".whiteLoad").fadeOut();
                        });
                    });
                });
            });
        }
    </script>
{/block}
