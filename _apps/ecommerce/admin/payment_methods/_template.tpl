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
        <h4 class="zFont-lg top-0 text4 boldText index-3">{$zPage->name}</h4>
        <div class="whiteLoad floatingSpace whiteBack index-2 row-12 widthAll rad-big" style="display:none"></div>
        <div id="paymentTable">
            {capture assign=zExtraFilters}[{ldelim}"key":"active","label":{$zThis->value("Status")|json_encode|raw},"column":2,"type":"boolean","attribute":"data-active"{rdelim},{ldelim}"key":"haslink","label":{$zThis->value("External Link")|json_encode|raw},"column":2,"type":"boolean","attribute":"data-haslink"{rdelim}]{/capture}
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
                        {foreach from=$zTools->zToolsGetAllPaymentMethods($l->id, false) item=p}
                            {$names[$p->id][$l->id] = $p->name}
                        {/foreach}
                    {/foreach}
                    {foreach from=$zTools->zToolsGetAllPaymentMethods($zContent->language->id, false) item=payment}
                        <tr>
                            <td>{$payment->id}</td>
                            <td>{$payment->name}</td>
                            <td>
                                <a href="#modalEditPaymentMethod" class="zButton paymentClick primary"
                                    data-name='{json_encode($names[$payment->id])}' id='zPayment-{$payment->id}'
                                    data-active='{$payment->is_active}' data-haslink='{$payment->has_link}'
                                    data-prefs='{json_encode($payment->prefs)}'>
                                    {zThis z="Edit"}
                                </a>
                            </td>
                            <td>
                                {if $payment->id != 1 && $payment->id != 2}
                                <a href="#modalDeletePayment" class="zButton paymentDeleteClick danger">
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
    {include file="_partials/modal.tpl"
        _mForm=$zContent->base_uri
        _mFormId="deletePayment"
        _mLabel="DeletePayment"
        _mHidden="<input id='delete_id_payment' name='id_payment_method' value=''><input type='hidden' name='form_type' value='delete-payment'>"
        _mTitle={zThis z="Delete Payment Method"}
        _mContent={zThis z="Are you sure you want to delete this payment method?"}
    }
    {include file="_partials/modal.tpl"
    _mSubmit={zThis z="Save"}
    _mForm=$zContent->base_uri
    _mLabel="EditPaymentMethod"
    _mFormId="editPaymentMethod"
    _mTitle={zThis z="Edit Payment Method"}
    _mContent="
    <input type='hidden' name='form_type' value='update-payment'>
    <input type='hidden' id='id_payment_method' name='id_payment_method' class='inputToClean' value=''>
    <div class='zGroup bottom-20'>
        <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='change_lang'>
            {zThis z="Select Language"}
        </label>
        <select class='zSelect pad-10 top-0 bottom-0' id='change_lang' name='change_lang' autocomplete='off'>
            {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
                <option value='{$l->id}' {if $zContent->language->id == $l->id}selected{/if}>{$l->name|escape}</option>
            {/foreach}
        </select>
    </div>
    <div id='paymentValues'>
    {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
        <div data-lang='{$l->id}' class='languageValue-{$l->id} {if $zContent->language->id != $l->id}displayNone{/if}'>
            <div class='zGroup bottom-20'>
                <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='paymentValue{$l->id}'>
                    {zThis z="Value"}
                </label>
                <input type='hidden' name='id_lang[]' value='{$l->id}'>
                <input name='value[{$l->id}]' type='text' class='inputToClean back-white pad-10 top-0 bottom-0 index-1'
                        placeholder='{zThis z="Value"}' autocomplete='off' id='paymentValue{$l->id}'>
            </div>
        </div>
    {/foreach}
    </div>
    <div class='bottom-20 maxW-400'>
        <input class='zSwitch' style='width:52px;margitop:-1px' type='checkbox' name='active' id='active'>
        <label class='right-5' for='active'>{zThis z="Status"}</label>
    </div>
    <div class='bottom-20 maxW-400'>
        <input class='zSwitch' style='width:52px;margitop:-1px' type='checkbox' name='has_link' id='has_link'>
        <label class='right-5' for='has_link'>{zThis z="Send Payment Information"}</label>
    </div>
    <div class='displayNone PaymentMethodPrefs' id='PaymentMethod1'>
        <div class='zGroup bottom-20'>
            <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='1_bank_number'>
                {zThis z="Bank Number"}
            </label>
            <input name='prefs[bank_number]' type='text' class='back-white pad-10 top-0 bottom-0 index-1'
                    placeholder='{zThis z="Value"}' autocomplete='off' id='1_bank_number'>
        </div>
        <div class='zGroup bottom-20'>
            <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='1_name_surname'>
                {zThis z="Name"} {zThis z="Surname"}
            </label>
            <input name='prefs[name_surname]' type='text' class='back-white pad-10 top-0 bottom-0 index-1'
                    placeholder='{zThis z="Value"}' autocomplete='off' id='1_name_surname'>
        </div>
    </div>
    <div class='displayNone PaymentMethodPrefs' id='PaymentMethod2'>
        <div class='zGroup bottom-20'>
            <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='2_bank'>
                {zThis z="Select a Bank"}
            </label>
            <select class='zSelect pad-10 top-0 bottom-0' id='2_bank' name='prefs[bank]' autocomplete='off'>
                <option disabled>{zThis z="Choose..."}</option>
                <option value='akbankv3'>Akbank (v3)</option>
                <option value='akbank'>Akbank</option>
                <option value='finansbank'>QNB Finansbank</option>
                <option value='qnbfinansbank-payfor'>QNB Finansbank-PayFor</option>
                <option value='halkbank'>Halkbank</option>
                <option value='teb'>TEB</option>
                <option value='isbank'>İşbank</option>
                <option value='sekerbank'>Şeker Bank</option>
                <option value='yapikredi'>Yapıkredi</option>
                <option value='albaraka'>Albaraka</option>
                <option value='garanti'>Garanti</option>
                <option value='vakifbank'>VakıfBank VPOS</option>
                <option value='vakifbank-cp'>VakıfBank PayFlex Common Payment</option>
                <option value='ziraat-vpos'>Ziraat Bankası</option>
                <option value='denizbank'>DenizBank InterPos</option>
                <option value='kuveytpos'>KuveyTürk</option>
            </select>
        </div>
        <div class='zGroup bottom-20'>
            <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='2_store_number'>
                {zThis z="Store Number"}
            </label>
            <input name='prefs[store_number]' type='text' class='back-white pad-10 top-0 bottom-0 index-1'
                    placeholder='{zThis z="Value"}' autocomplete='off' id='2_store_number'>
        </div>
        <div class='zGroup bottom-20'>
            <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='2_api_user'>
                {zThis z="API User"}
            </label>
            <input name='prefs[api_user]' type='text' class='back-white pad-10 top-0 bottom-0 index-1'
                    placeholder='{zThis z="Value"}' autocomplete='off' id='2_api_user'>
        </div>
        <div class='zGroup bottom-20'>
            <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='2_api_password'>
                {zThis z="API User Password"}
            </label>
            <input name='prefs[api_password]' type='text' class='back-white pad-10 top-0 bottom-0 index-1'
                    placeholder='{zThis z="Value"}' autocomplete='off' id='2_api_password'>
        </div>
        <div class='zGroup bottom-20'>
            <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='2_payment_model'>
                {zThis z="Payment Model"}
            </label>
            <select class='zSelect pad-10 top-0 bottom-0' id='2_payment_model' name='prefs[payment_model]' autocomplete='off'>
                <option disabled>{zThis z="Choose..."}</option>
                <option value='3d'>3D Secure</option>
                <option value='3d_pay'>3D Pay</option>
                <option value='3d_pay_hosting'>3D Pay Hosting</option>
                <option value='3d_host'>3D Host</option>
                <option value='regular'>Non-Secure</option>
            </select>
        </div>
        <div class='zGroup bottom-20'>
            <label class='back7 borderForm boldMin-1 boldNoR pad-10 text6' for='2_store_key'>
                {zThis z="Store Key"}
            </label>
            <input name='prefs[store_key]' type='text' class='back-white pad-10 top-0 bottom-0 index-1'
                    placeholder='{zThis z="Value"}' autocomplete='off' id='2_store_key'>
        </div>
    </div>
    {foreach from=$zArea.PaymentMethods key=id item=child}
        <div class='displayNone' id='PaymentMethod{$id}'>
            {foreach from=$child item=item}
                {$item}
            {/foreach}
        </div>
    {/foreach}
    "}
{/block}

{block name="zBottom" append}
<script>
    function featurettes(el) {
        window.location.assign("#modalEditPaymentMethod");

        var ths = $(el);
        var names = JSON.parse(ths.attr("data-name"));
        var active = ths.attr("data-active");
        var has_link = ths.attr("data-haslink");
        var prefs = ths.attr("data-prefs") != "null" ? JSON.parse(ths.attr("data-prefs")) : null;

        $("#change_lang").val("{$zContent->language->id}").trigger("change");
        $("#id_payment_method").val(ths.attr("id").replace("zPayment-", ""));
        $("#active").prop("checked", (active == "1") ? true : false);
        $("#has_link").prop("checked", (has_link == "1") ? true : false);

        $(".PaymentMethodPrefs").addClass("displayNone");
        var special = $("#PaymentMethod" + ths.attr("id").replace("zPayment-", ""));
        if (special.length) {
            special.removeClass("displayNone");
            if (prefs) {
                special.find("select, input").each(function() {
                    var name = $(this).attr("name").replace(/^prefs\[|\]$/g, "");
                    if (prefs[name]) {
                        $(this).val(prefs[name]);
                    }
                });
            }
        }

        $("[class*='languageValue-']").each(function() {
            var t = $(this);
            var id_lang = t.attr("data-lang");

            t.find("[name^='value']").val(names[id_lang]);
        });
    }

    function clickActions() {
        $(".paymentClick").click(function() {
            featurettes(this);
        });
        $(".paymentDeleteClick").click(function() {
            var id_payment = $(this).parent().parent().children().eq(0).text();
            $("#delete_id_payment").val(id_payment);
        });
    }

    function paymentTable() {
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
        paymentTable();

        $("#change_lang").change(function() {
            var t = $(this);
            var id_lang = t.val();
            $("#paymentValues > [data-lang]").addClass("displayNone");
            $("#paymentValues > [data-lang='" + id_lang + "']").removeClass("displayNone");
        });

        $(".zForm").submit(function(e) {
            e.preventDefault();

            var form = $(this).clone();
            if (form.find("select")) {
                form.find("select").each(function() {
                    var name = $(this).attr("name");
                    var value = $("[name='" + name + "'] option").filter(":selected").val();
                    $(this).val(value);
                });
            }
            form.find(".PaymentMethodPrefs").each(function() {
                if ($(this).hasClass("displayNone")) {
                    $(this).remove();
                }
            });
            var post_url = form.attr("action");
            var post_data = form.serialize();

            ajax_request("POST", post_url, post_data, function(data) {
                window.location.assign("#");
                $(".whiteLoad").fadeIn(400, function() {
                    window.zTables[0].destroy();
                    $("#paymentTable").load(window.location.href + " #paymentTable > *", function() {
                        zTable();
                        paymentTable();
                        $(".whiteLoad").fadeOut();
                    });
                });
            });
        });
    }
</script>
{/block}
