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
        <div class="whiteBack rad-big pad-20 zFont-md">
            <h4 class="zFont-lg top-0 text4 boldText">{zThis z="Category List"}</h4>
            <a href="{$zContent->srcFull["_main"]}_admin/layouts/categories/create/" class="zButton zHov-zShadow5 primary sweet zFont-md">
                <i class="fas fa-plus-square right-10"></i>
                {zThis z="Add New Category"}
            </a>
            <div class="top-20"></div>
            <table class="zTable" no_sort="2-3">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>{zThis z="Name"}</th>
                        <th data-z-filter="off">{zThis z="Edit"}</th>
                        <th data-z-filter="off">{zThis z="Delete"}</th>
                    </tr>
                </thead>
                <tbody>
                    {foreach from=$zCategoryTools->zCategoryGetAll($zUser->id_lang_closest) item=cat}
                        <tr id="zCategory-{$cat->id}">
                            <td>{$cat->id}</td>
                            <td>{$cat->name}</td>
                            <td>
                                <a href="{$zContent->srcFull["_main"]}_admin/layouts/categories/edit/index.php?id_category={$cat->id}" class="zButton zHov-zShadow5 primary sweet">
                                     {zThis z="Edit"}
                                </a>
                            </td>
                            <td>
                                {include file="_partials/modal.tpl"
                                    _mButton={zThis z="Delete"}
                                    _mForm=$zContent->base_uri
                                    _mLabel=$cat->id
                                    _mHidden="<input name='id_category' value='{$cat->id}'>"
                                    _mTitle={zThis z="Delete Category"}
                                    _mContent={zThis z="Are you sure you want to delete this category?"}
                                }
                            </td>
                        </tr>
                    {/foreach}
                </tbody>
            </table>
        </div>
    </div>
{/block}

{block name="zBottom" append}
    <script>
        function deleteFromTable(datatable) {
            // delete form functions
            $(".zForm").submit(function(e) {
                e.preventDefault();

                window.location.assign("#");
                var form = $(this).clone();
                var id_category = form.find("input[name='id_category']").val();
                var post_url = form.attr("action");
                var post_data = form.serialize();

                ajax_request("POST", post_url, post_data, function(data) {
                    datatable.data.data.forEach(child => {
                        var id = datatable.data.data.indexOf(child);
                        if (child[0].text == id_category) {
                            datatable.rows.remove(id);
                        }
                    });
                });
            });
        }
        function zPageJS() {
            window.zTables.forEach((item, i) => {
                item.on("datatable.page", function(page) {
                    $(".zTable").find("a").click(magicLinks);
                    deleteFromTable(item);
                });
                item.on("datatable.sort", function(column, direction) {
                    $(".zTable").find("a").click(magicLinks);
                    deleteFromTable(item);
                });
                deleteFromTable(item);
            });
        }
    </script>
{/block}
