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
    <!-- filepond -->
    <link rel="stylesheet" href="{$zContent->srcFull["scripts"]}/filepond/filepond.css">
    <link rel="stylesheet" href="{$zContent->srcFull["scripts"]}/filepond/filepond-plugin-image-preview.css">
    <link rel="stylesheet"
        href="{$zContent->srcFull["scripts"]}/filepond/filepond-plugin-media-preview/filepond-plugin-media-preview.min.css">
{/block}

{block name="zContent" append}
    <div class="whiteBack rad-big pad-20 font-16">
        <h4 class="font-19 top-0 text4 boldText">{zThis z="Installed Builds"}</h4>
        <a href="#modalupload" class="zButton zHov-zShadow5 primary sweet font-16">
            <i class="fas fa-plus-square right-10"></i>
            {zThis z="Install a Build"}
        </a>
        <ul id="zBuilds" class="zList top-20">
            {foreach from=$zBuilds item=bld}
                <li class="text2 pointThis">
                    {$bld->nameStarter}
                    <div class="inRight" id="{$bld->folder}">
                        <label class="right-5" for="page_status_{$bld->folder}">{zThis z="Status"}</label>
                        <input class="zSwitch" type="checkbox" name="page_status_{$bld->folder}"
                            style="width:52px;margin-top:-1px" id="page_status_{$bld->folder}"
                            {if $bld->active == true}checked{/if}>
                        <input type="hidden" name="createdPages_{$bld->folder}" value="{implode(',', $bld->createdPages)}" />
                    </div>
                </li>
            {/foreach}
        </ul>
    </div>
    <div class="whiteBack rad-big pad-20 font-16 top-20">
        <h4 class="font-19 top-0 text4 boldText">{zThis z="Installed Scripts"}</h4>
        <ul class="zList">
            {foreach from=$scripts item=script}
                <li class="text2 pointThis">
                    {$script.name} <span class="gray2 font-13 padL-5">{if isset($script.signature)}{$script.signature}{/if} ({if isset($script.license)}{$script.license}{/if})</span>
                    <div class="inRight">
                        v {$script.version}
                    </div>
                </li>
            {/foreach}
        </ul>
    </div>
    <script>
        $(".zSwitch").each(function(index) {
            $(this).on("click", function() {
                // create a new formdata
                var data = new FormData();
                data.set("form_type", "switchBuild");
                data.set("folder", $(this).parent().attr("id"));
                data.set("langcode", "{$zContent->language->iso_code}");
                data.set("createdPages", $(this).next().val());

                $.ajax({
                    type: "POST",
                    url: "{$zContent->base_uri}",
                    data: data,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        var data = JSON.parse(response);

                        if (data["type"] == "error") {
                            var errorColor = "#f3616d";
                        }

                        Toastify({
                            text: data["message"],
                            duration: 3000,
                            backgroundColor: errorColor
                        }).showToast();
                    }
                });
            });
        });
    </script>
    {include file="{$zContent->src["admin"]}/_partials/modal.tpl"
    _mLabel=upload
    _mTitle={zThis z="Install a Build"}
    _mContent="
<div style='min-width:250px'>
    <input class='displayNone' value='{$content}'>
    <input type='file' class='filepond'>
</div>
<div class='displayNone waiting'>{zThis z="Please wait, do not close this window."}</div>
"
    _noClose=true
    }
{/block}

{block name="zBottom" append}
    <!-- filepond plugins -->
    <script src="{$zContent->srcFull["scripts"]}/filepond/filepond-plugin-file-validate-size.js"></script>
    <script src="{$zContent->srcFull["scripts"]}/filepond/filepond-plugin-file-validate-type.js"></script>
    <script src="{$zContent->srcFull["scripts"]}/filepond/filepond-plugin-file-rename.js"></script>
    <script src="{$zContent->srcFull["scripts"]}/filepond/filepond-plugin-image-preview.js"></script>
    <script
        src="{$zContent->srcFull["scripts"]}/filepond/filepond-plugin-media-preview/filepond-plugin-media-preview.min.js">
    </script>

    <!-- filepond -->
    <script
        src="{$zContent->srcFull["scripts"]}/filepond/locale/{$zContent->language->four_code}.js">
        
    </script>
    <script src="{$zContent->srcFull["scripts"]}/filepond/filepond.js"></script>
    <script>
        // this is to upload an archive to server,
        function uploadZip(zip, name, filepond, filepondID) {
            $("#modalupload").find(".waiting").removeClass("displayNone");

            // create a new formdata
            var data = new FormData();
            data.set("form_type", "upload_build");
            data.set("langcode", "{$zContent->language->iso_code}");
            data.set("filename", name);
            // send the file to server
            data.append("fileToUpload", zip);
            $.ajax({
                url: "{$zContent->base_uri}",
                cache: false,
                contentType: false,
                processData: false,
                data: data,
                type: "POST",
                success: function(response) {
                    var data = JSON.parse(response);
                    window.location.assign("#");

                    if (data["type"] == "error") {
                        var errorColor = "#f3616d";
                    }

                    Toastify({
                        text: data["message"],
                        duration: 3000,
                        backgroundColor: errorColor
                    }).showToast();
                    $("#zBuilds").load(window.location.href + " #zBuilds > *");
                }
            });
        }

        function zPageJS() {
            // register filepond plugins
            FilePond.registerPlugin(
                // validates the size of the file...
                FilePondPluginFileValidateSize,
                // validates the file type...
                FilePondPluginFileValidateType,
                // preview the image file type...
                FilePondPluginImagePreview,
                // preview the vide file type...
                FilePondPluginMediaPreview,
                // rename
                FilePondPluginFileRename,
            );

            // set filepond language
            FilePond.setOptions(window["{$zContent->language->four_code}"]);

            // start the pond, filepond
            pond = FilePond.create(document.querySelector(".filepond"), {
                allowImagePreview: true,
                maxFileSize: "20MB",
                fileValidateTypeDetectType: (source, type) => new Promise((resolve, reject) => {
                    // Do custom type detection here and return with promise
                    resolve(type);
                })
            });

            // set filepond server
            FilePond.setOptions({
                server: "./",
            });

            // callbacks for filepond
            $(".filepond").each(function() {
                // when a file added in a filepond, we will have to upload it
                // to server
                $(this).on("FilePond:processfilestart", function(e) {
                    // calling the uploading service
                    uploadZip(e.detail.file.file, "build", e.target, e.detail.file.id);
                });

                $(this).on("FilePond:processfile", function(e) {});
            });
        }
    </script>
{/block}