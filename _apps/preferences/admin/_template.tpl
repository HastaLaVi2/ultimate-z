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
<div class="z-preference-page">
    {include file="preferences/admin/_sections/{$preferenceSection}.tpl"}
</div>
    {include file="_partials/modal.tpl"
    _mLabel=update
    _mTitle={zThis z="Updating"}
    _mContent={zThis z="Please wait, your ultimate Z is upping..."}
    _noClose=true
    }
    {include file="_partials/modal.tpl"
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