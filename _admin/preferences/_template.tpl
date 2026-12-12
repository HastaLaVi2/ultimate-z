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
<div>
    <div class="zCol-6 colTop padR-10" zMob-1200="zCol-12 padR-0">
        <section class="whiteBack rad-big pad-20 zFont-md">
            <h4 class="zFont-lg top-0 text4 boldText">{zThis z="Site Settings"}</h4>
            <form class="zForm zUser-preferences-form" method="POST" role="form" action="{$zContent->base_uri}">
                <input type="text" class="zInput displayNone" value="true" name="preferences">
                <div class="col-12">
                    <div class="zGroup">
                        <label for="siteName" class="zAddon">
                            {zThis z="Site Name"}
                        </label>
                        <input id="siteName" type="text" class="zInput" value="{$z->name}" aria-label="Username"
                            aria-describedby="basic-addon1" name="site_name">
                    </div>
                    <div class="padTB-15">
                        <input class="zSwitch" type="checkbox" name="enabledSite" id="enabledSite"
                            {if $z->status == "enabled"}value="enabled" checked{/if}>
                        <label for="enabledSite">
                            {if $z->status == "enabled"}
                                {zThis z="Disable site"}
                            {else}
                                {zThis z="Enable site"}
                            {/if}
                        </label>
                        <span class="enable displayNone">{zThis z="Enable site"}</span>
                        <span class="disable displayNone">{zThis z="Disable site"}</span>
                        <div class="zFont-xs">
                            {zThis z="This option will determine whether your website should be open to the internet or not. If this is disabled, the system will recognise your IP and let you see the website, but others will not."}
                        </div>
                    </div>
                    <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR padB-15"></div>
                    <h6 class="bottom-0 top-0 font-1em">{zThis z="404 Error Page"}</h6>
                    <div class="padTB-15">
                        <input class="zSwitch" type="checkbox" name="error_page" id="error_page"
                            value="{if $z->error == "enabled"}enabled{else}disabled{/if}"
                            {if $z->error == "enabled"}checked{/if}>
                        <label for="error_page">
                            {if $z->error == "enabled"}
                                {zThis z="Disable 404 error page"}
                            {else}
                                {zThis z="Enable 404 error page"}
                            {/if}
                        </label>
                        <span class="enable displayNone">{zThis z="Enable 404 error page"}</span>
                        <span class="disable displayNone">{zThis z="Disable 404 error page"}</span>
                        <div class="zFont-xs">
                            {zThis z="This option will determine whether your website should display a 404 error page, or redirect to homepage when an unknown url entered."}
                        </div>
                    </div>
                    <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR padB-15"></div>
                    <h6 class="bottom-0 top-0 font-1em">{zThis z="Enable or Disable Languages on Frontend"}</h6>
                    <div class="padT-10">
                        {assign var=alllangs value=$zTools->zToolsGetAllLangs()}
                        <ul class="cleanList nextToEach bottom-10">
                            {foreach from=$alllangs item=lang}
                                <li style="padding-left: 0">
                                    <div>
                                        <input type="checkbox" id="language{$lang->id}" name="languages[]" value="{$lang->id}"
                                            {if !$lang->disabled}checked{/if}>
                                        <label for="language{$lang->id}">{$lang->name}</label>
                                    </div>
                                </li>
                            {/foreach}
                        </ul>
                    </div>
                    <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR padB-15"></div>
                    <h6 class="bottom-10 top-0 font-1em">{zThis z="Select Login Type for ultimate Z"}</h6>
                    <div class="zGroup bottom-20">
                        <label class="zAddon" for="login_type">
                            {zThis z="Select a Type"}
                        </label>
                        <select class="zSelect" id="login_type" name="login_type"
                            autocomplete="off">
                            <option disabled>{zThis z="Choose..."}</option>
                            <option value="namesurname" {if $z->login_type == "namesurname"}selected{/if}>{zThis z="Name and Surname"}</option>
                            <option value="username" {if $z->login_type == "username"}selected{/if}>{zThis z="Username"}</option>
                        </select>
                    </div>
                    <button class="zButton primary block">{zThis z="Submit"}</button>
                </div>
            </form>
        </section>
        <section class="whiteBack rad-big pad-20 zFont-md top-20">
            <h4 class="zFont-lg top-0 text4 boldText">{zThis z="Clear Caches"}</h4>
            <p class="top-0 font-1em">
                {zThis z="This action will erase all caches from your website."}</p>
            <form class="zForm zUser-preferences-form" method="POST" role="form" action="{$zContent->base_uri}">
                <input type="text" class="zInput displayNone" value="true" name="clearCache">
                <button class="zButton primary block">{zThis z="Clear Caches"}</button>
            </form>
        </section>
        <section class="whiteBack rad-big pad-20 zFont-md top-20">
            <h4 class="zFont-lg top-0 text4 boldText">{zThis z="Software Update"}</h4>
            <p class="top-0 font-1em">
                {zThis z="Installed version"}: <b>{$zVersion}</b><br>
                {zThis z="Updates come from the signed releases of ultimate Z on GitHub. Your theme, uploads and settings are kept, and the replaced files are backed up in _config/update."}</p>
            <form class="zForm zUser-preferences-form bottom-10" method="POST" role="form" action="{$zContent->base_uri}">
                <input type="text" class="zInput displayNone" value="true" name="checkUpdate">
                <button class="zButton secondary block">{zThis z="Check for updates"}</button>
            </form>
            <form class="zForm zSure" method="get" role="form" action="#modalsure">
                <button class="zButton primary block">{zThis z="Update"}</button>
            </form>
        </section>
    </div>
    <div class="zCol-6 colTop padL-10" zMob-1200="zCol-12 padL-0">
        <section class="whiteBack rad-big pad-20 zFont-md top-0" zMob-1200="top-20">
            <h4 class="zFont-lg top-0 text4 boldText">{zThis z="Time & Number Options"}</h4>
            <form class="zForm zUser-preferences-form" method="POST" role="form" action="{$zContent->base_uri}">
                <input type="text" class="zInput displayNone" value="true" name="time_currency">
                <div class="bottom-20">
                    <h6 class="bottom-10 top-0 zFont-lg">{zThis z="Date Format"}</h6>
                    <div class="zGroup bottom-20">
                        {$dateFormat = "`$z->date_php`;`$z->date_js`"}
                        <label class="zAddon" for="date_format">
                            {zThis z="Select a Type"}
                        </label>
                        <select class="zSelect" id="date_format" name="date_format"
                            autocomplete="off">
                            <option disabled>{zThis z="Choose..."}</option>
                            <option value="d.m.Y;DD.MM.YYYY" {if $dateFormat == "d.m.Y;DD.MM.YYYY"}selected{/if}>{zThis z="European Format"} (31.12.{date("Y")})</option>
                            <option value="m/d/Y;MM/DD/YYYY" {if $dateFormat == "m/d/Y;MM/DD/YYYY"}selected{/if}>{zThis z="American Format"} (12/31/{date("Y")})</option>
                        </select>
                    </div>
                </div>
                <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR padB-15"></div>
                <div class="bottom-20">
                    <h6 class="bottom-10 top-0 zFont-lg">{zThis z="Number Format"}</h6>
                    <div class="zGroup bottom-10">
                        <label class="zAddon" for="currency_thousands_separator">
                            {zThis z="Thousands Separator"}
                        </label>
                        <input id="currency_thousands_separator" type="text" class="zInput index-1" value="{$z->cur_thousands_separator}" name="currency_thousands_separator">
                    </div>
                    <div class="zGroup bottom-10">
                        <label class="zAddon" for="currency_decimals">
                            {zThis z="Decimals"}
                        </label>
                        <input id="currency_decimals" type="text" class="zInput index-1" value="{$z->cur_decimals}" name="currency_decimals">
                    </div>
                    <div class="zGroup bottom-20">
                        <label class="zAddon" for="currency_decimal_point">
                            {zThis z="Decimal Point"}
                        </label>
                        <input id="currency_decimal_point" type="text" class="zInput index-1" value="{$z->cur_decimal_point}" name="currency_decimal_point">
                    </div>
                </div>
                <button class="zButton primary block">{zThis z="Submit"}</button>
            </form>
        </section>
        <section class="whiteBack rad-big pad-20 zFont-md top-20">
            <h4 class="zFont-lg top-0 text4 boldText">{zThis z="Membership"}</h4>
            <p class="top-0 bottom-0 font-1em">{zThis z="Visitors can sign up, log in and see their account on the site. The account link appears in the menu of the site."}</p>
            <form class="zForm zUser-preferences-form" method="POST" role="form" action="{$zContent->base_uri}">
                <input type="text" class="zInput displayNone" value="true" name="membership">
                <div class="padTB-15">
                    <input class="zSwitch" type="checkbox" name="members" id="members"
                        {if $z->members == "enabled"}value="enabled" checked{/if}>
                    <label for="members">
                        {if $z->members == "enabled"}{zThis z="Disable membership"}{else}{zThis z="Enable membership"}{/if}
                    </label>
                    <span class="enable displayNone">{zThis z="Enable membership"}</span>
                    <span class="disable displayNone">{zThis z="Disable membership"}</span>
                </div>
                <button class="zButton primary block">{zThis z="Submit"}</button>
            </form>
        </section>
        <section class="whiteBack rad-big pad-20 zFont-md top-20">
            <h4 class="zFont-lg top-0 text4 boldText">{zThis z="E-commerce Options"}</h4>
            <p class="top-0 bottom-0 font-1em">{zThis z="If this is to be an e-commerce network, enable the switch."}</p>
            <form class="zForm zUser-preferences-form" method="POST" role="form" action="{$zContent->base_uri}">
                <input type="text" class="zInput displayNone" value="true" name="e_commerce">
                <div class="padTB-15">
                    <input class="zSwitch" type="checkbox" name="eCommerce" id="eCommerce"
                        {if $z->eCommerce == "enabled"}value="enabled" checked{/if}>
                    <label for="eCommerce">
                        {if $z->eCommerce == "enabled"}
                            {zThis z="Disable e-commerce settings"}
                        {else}
                            {zThis z="Enable e-commerce settings"}
                        {/if}
                    </label>
                    <span class="enable displayNone">{zThis z="Enable e-commerce settings"}</span>
                    <span class="disable displayNone">{zThis z="Disable e-commerce settings"}</span>
                </div>
                <div class="{if $z->eCommerce == "enabled"}{else}displayNone{/if}">
                    <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR padB-15"></div>
                    <h6 class="bottom-10 top-0 zFont-lg">{zThis z="E-commerce Type"}</h6>
                    <div class="zGroup bottom-20">
                        <label class="zAddon" for="e_commerce_type">
                            {zThis z="Select a Type"}
                        </label>
                        <select class="zSelect" id="e_commerce_type" name="type"
                            autocomplete="off">
                            <option disabled>{zThis z="Choose..."}</option>
                            <option value="product" {if $z->eCommerce_type == "product"}selected{/if}>{zThis z="Product*"}</option>
                            <option value="reservation" {if $z->eCommerce_type == "reservation"}selected{/if}>{zThis z="Reservation*"}</option>
                        </select>
                    </div>
                    <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR padB-15"></div>
                    <h6 class="bottom-10 top-0 zFont-lg">{zThis z="Form Settings"}</h6>
                    <ul class="cleanList bottom-10">
                        <li style="padding-left: 0">
                            <div>
                                <input type="checkbox" id="national_id" name="national_id" value="1"
                                    {if $z->eCommerce_national_id}checked{/if}>
                                <label for="national_id">{zThis z="National ID"}</label>
                            </div>
                        </li>
                    </ul>
                    <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR padB-15"></div>
                    <h6 class="bottom-10 top-0 zFont-lg">{zThis z="Maximum Products Per Page"}</h6>
                    <div class="zGroup zNumber" step="1">
                        <input id="maximum_products" type="text" class="zInput index-1" value="{$z->eCommerce_maximum_products}" name="maximum_products">
                    </div>
                    <h6 class="bottom-10 top-10 zFont-lg">{zThis z="Pagination Type"}</h6>
                    <div class="zGroup bottom-20">
                        <label class="zAddon" for="pagination_type">
                            {zThis z="Select a Type"}
                        </label>
                        <select class="zSelect" id="pagination_type" name="pagination_type"
                            autocomplete="off">
                            <option disabled>{zThis z="Choose..."}</option>
                            <option value="scroll" {if $z->eCommerce_pagination == "scroll"}selected{/if}>{zThis z="Infinite scroll"}</option>
                            <option value="page" {if $z->eCommerce_pagination == "page"}selected{/if}>{zThis z="Pagination"}</option>
                        </select>
                    </div>
                </div>
                <button class="zButton primary block">{zThis z="Submit"}</button>
            </form>
        </section>
        <section class="whiteBack rad-big pad-20 zFont-md top-20">
            <h4 class="zFont-lg top-0 text4 boldText">{zThis z="E-mail"}</h4>
            <p class="top-0 font-1em">{zThis z="The SMTP server that sends the e-mails of your site (password renewal, orders). Without a server, the mail function of your hosting is used."}</p>
            <form class="zForm zUser-preferences-form" method="POST" role="form" action="{$zContent->base_uri}" autocomplete="off">
                <input type="text" class="zInput displayNone" value="true" name="mailSettings">
                <div class="zGroup bottom-10">
                    <label class="zAddon" for="mail_host">{zThis z="SMTP Server"}</label>
                    <input type="text" class="zInput" id="mail_host" name="host" value="{$zMail.host|escape}" placeholder="smtp.example.com">
                </div>
                <div class="zGroup bottom-10">
                    <label class="zAddon" for="mail_port">{zThis z="Port"}</label>
                    <input type="number" class="zInput" id="mail_port" name="port" value="{$zMail.port|escape}">
                    <select class="zSelect" id="mail_secure" name="secure">
                        <option value="tls" {if $zMail.secure == "tls"}selected{/if}>STARTTLS (587)</option>
                        <option value="ssl" {if $zMail.secure == "ssl"}selected{/if}>SSL/TLS (465)</option>
                        <option value="none" {if $zMail.secure == "none"}selected{/if}>{zThis z="None"} (25)</option>
                    </select>
                </div>
                <div class="zGroup bottom-10">
                    <label class="zAddon" for="mail_username">{zThis z="Username"}</label>
                    <input type="text" class="zInput" id="mail_username" name="username" value="{$zMail.username|escape}" autocomplete="off">
                </div>
                <div class="zGroup bottom-10">
                    <label class="zAddon" for="mail_password">{zThis z="Password"}</label>
                    <input type="password" class="zInput" id="mail_password" name="password" value="" autocomplete="new-password"
                        placeholder="{if $zMail.has_password}{zThis z="Saved, leave empty to keep it"}{/if}">
                </div>
                <div class="zGroup bottom-10">
                    <label class="zAddon" for="mail_from_email">{zThis z="Sender E-mail"}</label>
                    <input type="email" class="zInput" id="mail_from_email" name="from_email" value="{$zMail.from_email|escape}" placeholder="no-reply@{$smarty.server.HTTP_HOST|regex_replace:'/:\d+$/':''|escape}">
                </div>
                <div class="zGroup bottom-20">
                    <label class="zAddon" for="mail_from_name">{zThis z="Sender Name"}</label>
                    <input type="text" class="zInput" id="mail_from_name" name="from_name" value="{$zMail.from_name|escape}" placeholder="{$z->name|escape}">
                </div>
                <button class="zButton primary block">{zThis z="Submit"}</button>
            </form>
            <form class="zForm zUser-preferences-form top-10" method="POST" role="form" action="{$zContent->base_uri}">
                <input type="text" class="zInput displayNone" value="true" name="mailTest">
                <button class="zButton secondary block">{zThis z="Send a test e-mail to me"}</button>
            </form>
        </section>
    </div>
</div>
    {include file="{$zContent->src["admin"]}/_partials/modal.tpl"
    _mLabel=update
    _mTitle={zThis z="Updating"}
    _mContent={zThis z="Please wait, your ultimate Z is upping..."}
    _noClose=true
    }
    {include file="{$zContent->src["admin"]}/_partials/modal.tpl"
    _mFormId="zUser-update-form"
    _mForm=$zContent->base_uri
    _mLabel=sure
    _mHidden='<input type="text" name="langcode" class="zInput displayNone" value="{$zContent->language->iso_code}">
<input type="text" name="updateSite" class="zInput displayNone" value="true">'
    _mTitle={zThis z="Update"}
    _mContent={zThis z="Are you sure you want to update ultimate Z?"}
    }
{/block}

{block name="zBottom" append}
    <script>
        function zPageJS() {
            $(".zSwitch").change(function() {
                var el = $(this);
                var value = el.val();
                var enText = el.parent().find(".enable").text();
                var disText = el.parent().find(".disable").text();
                if (value == "enabled") {
                    el.next("label").text(enText);
                    el.val("disabled");
                    if (el.attr("id") == "eCommerce") {
                        el.parent().next().addClass("displayNone");
                    }
                } else {
                    el.next("label").text(disText);
                    el.val("enabled");
                    if (el.attr("id") == "eCommerce") {
                        el.parent().next().removeClass("displayNone");
                    }
                }
            });

            $(".zSure").submit(function(e) {
                e.preventDefault();
                window.location.assign("#modalsure");
            });

            // submit form functions
            $(".zUser-preferences-form").submit(function(e) {
                e.preventDefault();

                var form = $(this).clone();
                if (form.find("select")) {
                    form.find("select").each(function() {
                        var name = $(this).attr("name");
                        var value = $("[name='" + name + "'] option").filter(":selected").val();
                        $(this).val(value);
                    });
                }
                var post_url = form.attr("action");
                form.find("#login_type").val($("#login_type").val());
                var post_data = form.serialize();
                var pref = form.find("[name=preferences]");
                var e_com = form.find("[name=e_commerce]");

                ajax_request("POST", post_url, post_data, function(data) {
                    if (pref[0]) {
                        $("#siteNameLeft").load(window.location.href + " #siteNameLeft > *");
                        $("#siteNameRight").load(window.location.href + " #siteNameRight > *");
                    }
                    if (e_com[0]) {
                        $("#zSidebar").load(window.location.href + " #zSidebar > *", function() {
                            $(this).find("a").click(magicLinks);
                            zTog();
                        });
                    }
                });
            });
            $("#zUser-update-form").submit(function(e) {
                e.preventDefault();

                var form = $(this).clone();
                var post_url = form.attr("action");
                var post_data = form.serialize();

                window.location.assign("#modalupdate");
                $("body").css("overflow", "hidden");

                ajax_request("POST", post_url, post_data, function(data) {
                    window.location.assign("#");
                    $("body").css("overflow", "auto");
                });
            });
        }
    </script>
{/block}