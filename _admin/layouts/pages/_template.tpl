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
    <link rel="stylesheet" href="{$zContent->srcFull["scripts"]}/simple-datatables/style.css">
{/block}

{block name="zContent" append}
    <div class="col-12">
        <div class="whiteBack rad-big pad-20 font-16">
            <div class="index-3">
                <div class="zCol-4 colTop" zMob-1024="zCol-12">
                    <h4 class="font-19 top-0 text4 boldText index-3">{zThis z="Page List"}</h4>
                </div>
                <div class="zCol-8 colTop rightText" zMob-1024="zCol-12">
                    <div class="width-400 inLine" zMob-1024="width-all">
                        <div class="zGroup bottom-20">
                            <label class="back7 borderForm boldMin-1 boldNoR pad-10 text6" for="sort_cat">
                                {zThis z="Sort by Category"}
                            </label>
                            <select class="zSelect pad-10 top-0 bottom-0" id="sort_cat" name="sort_cat"
                                autocomplete="off">
                                <option disabled>{zThis z="Choose..."}</option>
                                <option value="0">{zThis z="All"}</option>
                                {foreach from=$zCategoryTools->zCategoryGetAll($zContent->language->id) item=cat}
                                    <option value="{$cat->id}">{$cat->name}</option>
                                {/foreach}
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <a href="{$zContent->srcFull["_main"]}_admin/layouts/pages/create/" class="zButton index-3 zHov-zShadow5 primary sweet font-16">
                <i class="fas fa-plus-square right-10"></i>
                {zThis z="Add New Page"}
            </a>
            <div class="top-20"></div>
            <div class="whiteLoad floatingSpace whiteBack index-2 row-12 widthAll rad-big" style="display:none"></div>
            <div id="pagesTable">
                <table class="zTable" no_sort="4-5">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>{zThis z="Sort"}</th>
                            <th>{zThis z="Name"}</th>
                            <th>{zThis z="Template"}</th>
                            <th>{zThis z="Edit"}</th>
                            <th>{zThis z="Delete"}</th>
                        </tr>
                    </thead>
                    <tbody>
                        {foreach from=$allPages item=page}
                            <tr>
                                <td>{$page["id_page"]-1000}</td>
                                <td>
                                    <span class="remove_data">{$page["sort"]}</span>
                                    <div class="zGroup" style="width:100px">
                                        <input class="zInput width-80 pad-10 top-0 bottom-0" style="background-color:white" value="{$page["sort"]}" type="text" onblur="validateInput()">
                                        <div class="back7 borderForm boldMin-1 text6 centerText" for="sort_cat">
                                            <div class="borderForm boldMin-1 boldNoL boldNoR boldNoT padLR-5 pointThis plus_sort">+</div>
                                            <div class="padLR-5 pointThis minus_sort">-</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{$page["page_name"]} <br><small><a href="{zPageUrl ID=$page["id_page"]}" target="_blank">({zThis z="View Page"})</a></small></td>
                                <td>{$page["template_name"]}</td>
                                <td>
                                    <a href="{$zContent->srcFull["_main"]}_admin/layouts/pages/edit/index.php?id_page={$page["id_page"]}" class="zButton zHov-zShadow5 primary sweet">
                                        {zThis z="Edit"}
                                    </a>
                                </td>
                                <td>
                                    {if $page["id_page"] !== "1001"}
                                        <a href="#modalDeletePage" class="zButton pageDeleteClick zHov-zShadow5 primary sweet">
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
    {include file="{$zContent->src["admin"]}/_partials/modal.tpl"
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
                updateSort();
                deleteClick();
            });
        }

        function zPageJS() {
            pageTable();

            $("#sort_cat").change(function() {
                $(".whiteLoad").fadeIn(400, function() {
                    window.zTables[0].destroy();
                    $("#pagesTable").load(window.location.href + " #pagesTable > *", { "sort_cat": $("#sort_cat").val()}, function() {
                        zTable();
                        pageTable();
                        $(".whiteLoad").fadeOut();
                    });
                });
            });
            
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
