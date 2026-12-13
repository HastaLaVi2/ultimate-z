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
    <div class="col-12 whiteBack rad-big pad-20 zFont-md">
        <div class="width-80 pad-10 top-0 bottom-0 display-none"></div>
        <h4 class="zFont-lg top-0 text4 boldText index-3">{if $z->eCommerce_type == "reservation"}{zThis z="Reservation List"}{else}{zThis z="Order List"}{/if}</h4>
        <div class="whiteLoad floatingSpace whiteBack index-2 row-12 widthAll rad-big" style="display:none"></div>
        <div id="orderTable">
            <table class="zTable" no_sort="{if $z->eCommerce_type == "reservation"}8-9{else}7-8{/if}">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>{zThis z="Customer"}</th>
                        <th>{zThis z="Status"}</th>
                        <th>{zThis z="City"}</th>
                        {if $z->eCommerce_type == "reservation"}<th>{zThis z="Daterange"}</th>{/if}
                        <th data-z-filter-type="date">{zThis z="Date"}</th>
                        <th data-z-filter="off" data-z-col="optional" data-z-col-default="hidden">{zThis z="Total"}</th>
                        <th data-z-filter="off">{zThis z="View"}</th>
                        <th data-z-filter="off">{zThis z="Delete"}</th>
                    </tr>
                </thead>
                <tbody>
                    {foreach from=$zOrderTools->zOrderGetAll($zContent->language->id) item=order}
                        <tr>
                            <td>{$order->id}</td>
                            <td>{$order->zOrderGetUser()->nameSurname}</td>
                            <td>
                                <select class="zSelect zStatusSelect widthAll" style="background-color:white">
                                    {foreach from=$zTools->zToolsGetAllStatuses($zContent->language->id) item=s}
                                    <option value="{$s->id}" {if $s->id == $order->id_status}selected{/if}>{$s->name}</option>
                                    {/foreach}
                                </select>
                            </td>
                            <td>
                                <input type="hidden" value="{$order->zOrderGetAddress()->id}">
                                <input class="zInput change_city back-white width-150" type="text" value="{$order->zOrderGetAddress()->city}">
                            </td>
                            {if $z->eCommerce_type == "reservation"}<td>{$order->dates[0]} - {$order->dates[2]}</td>{/if}
                            <td>{$order->date}</td>
                            <td>{$order->currency->icon} {$order->price1}</td>
                            <td>
                                <a href="{$zContent->srcFull["_main"]}_admin/e-commerce/orders/view_order/index.php?id_order={$order->id}" class="zButton zHov-zShadow5 primary sweet">
                                    {zThis z="View"}
                                </a>
                            </td>
                            <td>
                                <a href="#modalDeleteOrder" class="zButton orderDeleteClick danger">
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
        _mFormId="deleteOrder"
        _mForm=$zContent->base_uri
        _mLabel="DeleteOrder"
        _mHidden="<input id='delete_id_order' name='id_order' value=''><input type='hidden' name='form_type' value='delete-order'>"
        _mTitle={zThis z="Delete Order"}
        _mContent={zThis z="Are you sure you want to delete this order?"}
    }
{/block}

{block name="zBottom" append}
    <script>
    window.zSelectOrder = [];

    function selectChange(element, datatable) {
        var t = $(element);
        var i = t.parent().prev().prev().text();
        
        window.zSelectOrder[i] = t.val();

        ajax_request("POST", "{$zContent->base_uri}", { form_type:"update-order", id_order:i, id_status:t.val() }, function(data) {
            updateStatus(datatable);
        });
    }

    function updateStatus(datatable, onstart) {
        if (onstart) {
            datatable.data.data.forEach(child => {
                var id = Number(child[0].text);
                var sort = child[2] && child[2].data[1] ? child[2].data[1].childNodes.find(x => x.attributes && x.attributes.selected == "") : null;
                window.zSelectOrder[id] = sort && sort.attributes ? sort.attributes.value : "";
            });
        }
        $(".zStatusSelect").each(function() {
            var th = $(this);
            var id = th.parent().prev().prev().text();
            var sort = window.zSelectOrder[id];
            th.val("0");
            th.val(sort);
            datatable.data.data[th.parent().parent().attr("data-index")][1].order = window.zSelectOrder[id];

            var events = $._data(this, "events");
            if (events == null) {
                th.change(function() {
                    selectChange(this, datatable);
                });
            }
        });
    }

    function orderTable() {
        window.zTables.forEach((item, i) => {
            item.on("datatable.page", function(page) {
                updateStatus(item);
                $(".orderDeleteClick").click(function() {
                    var id_order = $(this).parent().parent().children().eq(0).text();
                    $("#delete_id_order").val(id_order);
                });
            });
            item.on("datatable.sort", function(column, direction) {
                updateStatus(item);
                $(".orderDeleteClick").click(function() {
                    var id_order = $(this).parent().parent().children().eq(0).text();
                    $("#delete_id_order").val(id_order);
                });
            });
            updateStatus(item, true);
            $(".orderDeleteClick").click(function() {
                var id_order = $(this).parent().parent().children().eq(0).text();
                $("#delete_id_order").val(id_order);
            });
        });
    }

    function zPageJS() {
        orderTable();

        var debounceTimer;
        $(".change_city").on("keyup change", function(e) {
            var th = $(this);
    
            clearTimeout(debounceTimer); // Clear the previous timeout if there's any
            
            debounceTimer = setTimeout(function(){
                ajax_request("POST", "{$zContent->base_uri}", { 
                    form_type: "change-city",
                    id_address: th.prev().val(),
                    city: th.val()
                });
            }, 250);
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
                    $("#orderTable").load(window.location.href + " #orderTable > *", function() {
                        zTable();
                        orderTable();
                        $(".whiteLoad").fadeOut();
                    });
                });
            });
        });
    }
    </script>
{/block}