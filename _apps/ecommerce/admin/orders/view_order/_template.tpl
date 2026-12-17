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

{$order_page = $zOrder->zOrderGetPage()}

{block name="zContent" append}
    <div class="col-12">
        <nav>
            <ol class="cleanList">
                <li><a href="{zPageUrl ID="25"}/index.php" class="inLine font-16">
                        <i class="fas fa-caret-left"></i>
                        {zPageName ID="25"}
                    </a></li>
            </ol>
        </nav>

        <form id="zOrder-form" class="zForm">
            <div class="col-4 colTop padR-10" zMob-1024="padB-20 padR-0">
                <div class="whiteBack rad-big pad-20 bottom-20">
                    <h4 class="font-19 top-0 text4 boldText">{zThis z="Customer"}</h4>
                    <a href="{$zContent->srcFull["_main"]}_admin/profile/index.php?id_user={$zOrder->zOrderGetUser()->id}">
                        <div class="font0">
                            <div class="width-70">
                                <img src="{$zContent->srcFull["images"]}/user/profile/{$zOrder->zOrderGetUser()->id_picture}.jpg" class="widthAll rad-half">
                            </div>
                            <div class="floatingSpace padL-85 padT-10">
                                <h5 class="top-0 bottom-0 font-20 text4">{$zOrder->zOrderGetUser()->nameSurname}</h5>
                                <h6 class="top-0 bottom-0 font-16 text6">{$zOrder->zOrderGetUser()->rank_name}</h6>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="whiteBack rad-big pad-20 bottom-20">
                    <h4 class="font-19 top-0 text4 boldText">{zThis z="Status"}</h4>
                    <select class="zSelect zOrderUpdate widthAll pad-10 top-0 bottom-0" name="id_status">
                        {foreach from=$zTools->zToolsGetAllStatuses($zContent->language->id) item=s}
                        <option value="{$s->id}" {if $s->id == $zOrder->id_status}selected{/if}>{$s->name}</option>
                        {/foreach}
                    </select>
                </div>
                <div class="whiteBack rad-big pad-20">
                    <h4 class="font-19 top-0 text4 boldText">{zThis z="Customer Information"}</h4>
                    <div>
                        {$zOrder->zOrderGetUser()->email}<br />
                        {$zOrder->zOrderGetAddress()->phone}<br />
                        {$zOrder->zOrderGetAddress()->address|raw}<br />
                        {$zOrder->zOrderGetAddress()->zip_code} {$zOrder->zOrderGetAddress()->city}, {$zOrder->zOrderGetAddress()->country}
                    </div>
                </div>
            </div>
            <div class="col-8 colTop padL-10" zMob-1024="padL-0">
                <div class="whiteBack rad-big pad-20 bottom-10">
                    <h4 class="font-19 top-0 text4 boldText">{zThis z="Information"}</h4>
                    <div>
                        {$order_page->name} <span class="font-14"><a href="{$zContent->srcFull["_main"]}_admin/layouts/pages/edit/index.php?id_page={$order_page->id}"
                        target="_blank">[{zThis z="Edit"}]</a></span> <span class="font-14"><a href="{zPageUrl ID=$order_page->id}"
                        target="_blank">[{zThis z="View Page"}]</a></span> <span class="font-14"><a href="{zPageUrl ID=34}/?id_order={$zOrder->id}&preview=1"
                        target="_blank">[{zThis z="Order Summary"}]</a></span>
                    </div>
                    <div class="borderForm boldMin-1 top-10 boldNoB boldNoL boldNoR padB-15"></div>
                    <div class="display-flex" zMob-768="display-block">
                        <div class="">
                            {zThis z="Order Date"}
                        </div>
                        <div class="flex-1 rightText">
                            <input id="order_date" name="order_date" class="pad-10 top-0 bottom-0 font-16 width-200" zMob-768="width-all" type="text" value="{$zOrder->date}">
                        </div>
                    </div>
                    <div class="display-flex top-10">
                        <div class="">{zThis z="Dates"}</div>
                        <div class="flex-1 rightText">
                            <input type="hidden" name="dates">
                            <input id="dates" name="dates_work" class="pad-10 top-0 bottom-0 font-16 width-200" zMob-768="width-all" type="text" value="{$zOrder->dates[0]} - {$zOrder->dates[2]}">
                        </div>
                    </div>
                    <div class="borderForm boldMin-1 top-10 boldNoB boldNoL boldNoR padB-15"></div>
                    <div class="display-flex" zMob-768="display-block">
                        <div class="">
                            {zThis z="Price 1"}
                        </div>
                        <div class="flex-1 rightText">
                            <span>
                                <input name="price1" class="zOrderUpdate pad-10 padL-45 top-0 bottom-0 font-16 width-200" zMob-768="width-all" type="text" value="{$zOrder->price1_raw}">
                                <div class="floatingSpace font-22 padL-10 index-2 gray2">
                                    <i class="fa-solid {$zOrder->currency->fontawesome}"></i>
                                </div>
                            </span>
                        </div>
                    </div>
                    <div class="display-flex top-10" zMob-768="display-block">
                        <div class="">
                            {zThis z="Price 2"}
                        </div>
                        <div class="flex-1 rightText">
                            <span>
                                <input name="price2" class="zOrderUpdate pad-10 padL-45 top-0 bottom-0 font-16 width-200" zMob-768="width-all" type="text" value="{$zOrder->price2_raw}">
                                <div class="floatingSpace font-22 padL-10 index-2 gray2">
                                    <i class="fa-solid {$zOrder->currency->fontawesome}"></i>
                                </div>
                            </span>
                        </div>
                    </div>
                    {if !empty($zOrder->zOrderGetFeatures())}
                    <div class="borderForm boldMin-1 top-10 boldNoB boldNoL boldNoR padB-15"></div>{/if}
                    {foreach from=$zOrder->zOrderGetFeatures() item=fet key=key}
                        <div class="display-flex {if $key > 0}top-10{/if}" zMob-768="display-block">
                            <div class="">
                                {$fet->name}
                            </div>
                            <div class="flex-1 rightText">
                                <span>
                                    <input name="features[{$fet->id}]" class="zOrderUpdate pad-10 {if $fet->type == "currency"}padL-45{/if} top-0 bottom-0 font-16 width-200" zMob-768="width-all" type="text" value="{$fet->data}">
                                    {if $fet->type == "currency"}
                                        <div class="floatingSpace font-22 padL-10 index-2 gray2">
                                            <i class="fa-solid {$zOrder->currency->fontawesome}"></i>
                                        </div>
                                    {/if}
                                </span>
                            </div>
                        </div>
                    {/foreach}
                    <div class="borderForm boldMin-1 top-10 boldNoB boldNoL boldNoR padB-15"></div>
                    <div>
                        <div class="zCol-6">{zThis z="Payment Method"}</div>
                        <div class="zCol-6 rightText">{$zOrder->zOrderGetPaymentMethod()->name}</div>
                    </div>
                    {if $zOrder->zOrderGetPaymentMethod()->has_link}
                        <div>
                            <div class="zCol-6">{zThis z="Send Payment Information"}</div>
                            <div class="zCol-6 rightText">
                                <input id="payment_link" type="hidden" value="{zPageUrl ID=26}/?id_order={$zOrder->id}&preview=2">
                                <div class="inLine top-15 bottom-10 right-10" zMob-800="right-0">
                                    <a id="sendLink" href="#send" onclick="sendLink()" class="zButton index-3 zHov-zShadow5 primary sweet font-16">
                                        <i class="fa-solid fa-share right-10"></i>
                                        {zThis z="Send"}
                                    </a>
                                </div>
                                <div class="inLine top-15 bottom-10">
                                    <a id="copyLink" href="#copy" onclick="copyLink()" class="zButton index-3 zHov-zShadow5 primary sweet font-16"
                                        data-copy="">
                                        <i class="fa-solid fa-copy right-10"></i>
                                        {zThis z="Copy"}
                                    </a>
                                </div>
                            </div>
                        </div>
                    {/if}
                </div>
            </div>
        </form>
    </div>
{/block}

{block name="zBottom" append}
    <script>
    function turnDate(date) {
        var type = "{$z->eCommerce_date_format_js}";
        let month = ((Number(date.getMonth())+1) < 10) ? "0" + (Number(date.getMonth())+1) : (date.getMonth()+1);
        let day = (date.getDate() < 10) ? "0" + date.getDate() : date.getDate();
        let year = date.getFullYear();

        return type == "{$z->date_js}" ? day+"."+month+"."+year : month+"/"+day+"/"+year;
    }
    function copyLink() {
        // get the text field
        var copyText = document.getElementById("payment_link").getAttribute("value");

        // copy the text inside the text field
        navigator.clipboard.writeText(copyText.trim().replace(/ /g, "%20"));

        Toastify({
            text: "{zThis z="Link copied."}",
            duration: 3000,
        }).showToast();
    }
    function sendLink() {
        // get the text field
        var copyText = document.getElementById("payment_link").getAttribute("value");

        ajax_request("POST", "{$zContent->base_uri}", {
            form_type:"send-payment-link",
            link: copyText.trim().replace(/ /g, "%20"),
            email:"{$zOrder->zOrderGetUser()->email}"
        });
    }
    function calentim(el, range) {
        $(el).calentim({
            format: "{$z->date_js|upper}", {* calentim reads moment tokens: dd.mm.yyyy is DD.MM.YYYY *}
            singleDate: range ? false : true,
            calendarCount: 1,
            autoCloseOnSelect: true,
            showHeader: false,
            showClean: false,
            showFooter: false,
            showTimePickers: false,
            locale: '{$zContent->language->iso_code}',
            startOnMonday: true,
            showOn: "bottom",
            autoAlign: true,
            cancelLabel: "{zThis z="Cancel"}",
            applyLabel: "{zThis z="Ok"}",
            onafterselect: function (instance, start, end) {
                var form = $("#zOrder-form").clone();
                if (form.find("select")) {
                    form.find("select").each(function() {
                        var name = $(this).attr("name");
                        var value = $("[name='" + name + "'] option").filter(":selected").val();
                        $(this).val(value);
                    });
                }
                form.append("<input name='form_type' value='update-order'>");
                form.append("<input name='id_order' value='{$zOrder->id}'>");

                var dates = $("#dates").val().split(" - ");
                var t1 = dates[0].split(".");
                var d1 = new Date(t1[2], Number(t1[1])-1, t1[0]);
                var t2 = dates[1].split(".");
                var d2 = new Date(t2[2], Number(t2[1])-1, t2[0]);
                d2.setDate(d2.getDate() - 1);
                var d3 = new Date(t2[2], Number(t2[1])-1, t2[0]);
                form.find("#dates").prev().val(turnDate(d1)+";"+turnDate(d2)+";"+turnDate(d3));

                var post_data = form.serialize();

                ajax_request("POST", "{$zContent->base_uri}", post_data);
            }
        });
    }
    function zPageJS() {
        $(".zOrderUpdate").change(function() {
            var form = $("#zOrder-form").clone();
            if (form.find("select")) {
                form.find("select").each(function() {
                    var name = $(this).attr("name");
                    var value = $("[name='" + name + "'] option").filter(":selected").val();
                    $(this).val(value);
                });
            }
            form.append("<input name='form_type' value='update-order'>");
            form.append("<input name='id_order' value='{$zOrder->id}'>");

            var dates = $("#dates").val().split(" - ");
            var t1 = dates[0].split(".");
            var d1 = new Date(t1[2], Number(t1[1])-1, t1[0]);
            var t2 = dates[1].split(".");
            var d2 = new Date(t2[2], Number(t2[1])-1, t2[0]);
            d2.setDate(d2.getDate() - 1);
            var d3 = new Date(t2[2], Number(t2[1])-1, t2[0]);
            form.find("#dates").prev().val(turnDate(d1)+";"+turnDate(d2)+";"+turnDate(d3));

            var post_data = form.serialize();

            ajax_request("POST", "{$zContent->base_uri}", post_data);
        });

        calentim("#order_date");
        calentim("#dates", true);
    }
    </script>
{/block}