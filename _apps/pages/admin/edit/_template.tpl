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
    <!-- summernote -->
    <link rel="stylesheet" href="{zLibrary id="summernote" file="assets/summernote-lite.min.css"}">

    <!-- filepond -->
    <link rel="stylesheet" href="{zLibrary id="filepond" file="assets/filepond.css"}">
    <link rel="stylesheet" href="{zLibrary id="filepond" file="assets/filepond-plugin-image-preview.css"}">
    <link rel="stylesheet"
        href="{zLibrary id="filepond" file="assets/filepond-plugin-media-preview/filepond-plugin-media-preview.min.css"}">
    <style>
        .hideForAddTop .hideForAdd {
            display: none;
        }

        .note-btn {
            font-size: 12px !important;
            height: auto !important;
            padding: 8px !important;
        }

        @media only screen and (max-width: 1024px) {
            .noColMobile {
                padding-left: 0px !important;
                padding-right: 0px !important;
            }
        }
    </style>
{/block}

{block name="zContent" append}
    <div class="col-12">
        <nav id="navig">
            <ol class="cleanList">
                <li class="font0">
                    {if $editPage[$zUser->id_lang_closest]->is_product}
                    <a href="{zPageUrl ID="32"}/index.php" class="inLine zFont-md">
                        <i class="fas fa-caret-left"></i>
                        {zPageName ID="32"}
                    </a>
                    {else}
                    <a href="{zPageUrl ID="6"}/index.php" class="inLine zFont-md">
                        <i class="fas fa-caret-left"></i>
                        {zPageName ID="6"}
                    </a>
                    {/if}
                </li>
            </ol>
        </nav>

        <div class="whiteBack rad-big zFont-md">
            <div class="whiteLoad floatingSpace whiteBack index-2 row-12 widthAll rad-big" style="display:none"></div>
            <form id="zPage-edit-form" class="zForm" method="POST" role="form" enctype="multipart/form-data"
                action="{$zContent->base_uri}">
                <input type="hidden" name="remove_files" id="remove_files">
                <div class="pos-sticky index-3 zTop-80 whiteBack pad-20 rad-t-big boldMin-1 boldNoL boldNoR boldNoT borderForm" zMob-1200="pad-10 zTop-115" zMob-768="pad-10">
                    {if $zPage->id == 5}
                    <div class="inLeft index-10" id="pageAddress">
                        <h4 class="zFont-sm top-0 bottom-0 text6 boldText">{zThis z="Editing page:"}</h4>
                        <h4 class="zFont-lg top-0 text4 boldText bottom-5">
                            {$zPageTools->zPageGetPageName($smarty.get.id_page, $zUser->id_lang_closest)}
                            <span class="zFont-sm"><a href="{zPageUrl ID=$smarty.get.id_page}"
                                    target="_blank">[{zThis z="View Page"}]</a></span>
                        </h4>
                    </div>
                    {else}
                    <h4 class="inLeft zFont-lg top-0 text4 boldText bottom-0">{if $editPage[$zUser->id_lang_closest]->is_product}{zThis z="Add New Product"}{else}{zThis z="Add New Page"}{/if}</h4>
                    {/if}
                    <div class="rightText">
                        <div class="inLine width-350 zMob-widthAll">
                            <div class="zGroup">
                                <label class="zAddon" zMob-768="zFont-sm" for="change_lang">
                                    {zThis z="Select Language"}
                                </label>
                                <select class="zSelect" zMob-768="zFont-sm" id="change_lang" name="change_lang"
                                    autocomplete="off">
                                    <option disabled>{zThis z="Choose..."}</option>
                                    {$zTools->zToolsGetLanguages($zUser->id_lang_closest, true)}
                                </select>
                            </div>
                        </div>
                        {if $zPage->id == 4}
                        <div class="inLine width-350 zMob-widthAll">
                            <div class="zGroup padL-20 zMob-padL-0">
                                <label class="zAddon" for="change_template">
                                    {zThis z="Choose a Template"}
                                </label>
                                <select class="zSelect" id="change_template" name="change_template">
                                    <option disabled>{zThis z="Choose..."}</option>
                                    {$zTools->zToolsGetTemplates($zUser->id_lang_closest)}
                                </select>
                            </div>
                            <script>
                                $("#change_template").change(function() {
                                    $(".hookFor").css("display", "none");
                                    $(".hookFor" + $("#change_template").val()).css("display", "block");
                                });
                            </script>
                        </div>
                        {/if}
                    </div>
                </div>
                <div class="pad-20" zMob-768="pad-10">
                    {if $zPage->id == 5}
                    <div><input name="id_page" id="id_page" type="text" value="{$smarty.get.id_page}" style="display:none"></div>
                    {/if}
                    <div class="col-8 colTop padR-10 padT-10" zMob-1024="padR-0">
                        <h6 class="bottom-10 top-0 font-1em">{zThis z="Title"}</h6>
                        <div class="bottom-10">
                            <input name="page_url" id="page_url" type="text" class="zInput padL-45"
                                value="{$editPage[$zUser->id_lang_closest]->url}" placeholder="{zThis z="URL with / at start"}">
                            <div class="zInputIcon">
                                <i class="fas fa-file-code"></i>
                            </div>
                        </div>
                        {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
                        <div class="divFor{$l->id} divFor" style="{if $l->id !== $zUser->id_lang_closest}display: none{/if}">
                            <div><input name="id_lang[{$l->id}]" id="id_lang_{$l->id}" type="text" value="{$l->id}"
                                    style="display:none"></div>
                            <div class="bottom-10">
                                <input name="page_name[{$l->id}]" id="page_name_{$l->id}" type="text" class="page-title padL-45"
                                    value="{$editPage[$l->id]->name}" placeholder="{zThis z="Title"}">
                                <div class="zInputIcon">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                            </div>
                        </div>
                        {/foreach}
                        <h6 class="bottom-10 top-20 font-1em">{zThis z="Meta Description"}</h6>
                        <div class="zFont-xs">{zThis z="If you do not enter a meta description, the first text on the page will be used."}</div>
                        {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
                            <div class="divFor{$l->id} divFor" style="{if $l->id !== $zUser->id_lang_closest}display: none{/if}">
                                <div class="bottom-10 top-10">
                                    <input name="page_meta[{$l->id}]" id="page_meta_{$l->id}" type="text" class="padL-45"
                                        value="{$editPage[$l->id]->meta}">
                                    <div class="zInputIcon">
                                        <i class="fas fa-keyboard"></i>
                                    </div>
                                </div>
                            </div>
                        {/foreach}
                        {if $zPage->id == 4}
                        <script>
                            $(".page-title").keyup(function() {
                                $("#page_url").val("/" + slug($(this).val()));
                            });
                        </script>
                        {/if}
                        {if $z->eCommerce == "enabled"}
                            <h6 class="bottom-10 top-20 font-1em">{zThis z="E-commerce Options"}</h6>
                            <div class="bottom-10">
                                <input  class="zSwitch" type="checkbox" name="is_all" id="is_all"
                                    {if $editPage[$l->id]->is_all}value="enabled" checked{/if}>
                                <label for="is_all">{zThis z="This is an all-products page"}</label>
                                <div class="zFont-xs">{zThis z="Determine if the page has a list of products content, to get the necessary functions working from the serverside."}</div>
                                <script>
                                $("#is_all").on("click",function(){
                                    if(this.checked) {
                                        $("#allproductsData").removeClass("displayNone");
                                    } else {
                                        $("#allproductsData").addClass("displayNone");
                                    }
                                });
                                </script>
                            </div>
                            <div id="allproductsData" class="{if $editPage[$l->id]->is_all}{else}displayNone {/if}back7 pad-15 top-15 rad-small bottom-15">
                                <h7 class="bottom-12 top-0 zFont-lg boldText">{zPageName ID="20"}</h7>
                                {assign var=opt_features value=$zFeatureTools->zFeatureGetAll($zContent->language->id)}
                                <ul class="cleanList nextToEach bottom-10">
                                    {foreach from=$opt_features item=f}
                                        <li class="padL-0 padB-0">
                                            <div>
                                                <input type="checkbox" id="all_options_fet{$f->id}"
                                                    name="all_options[features][]" value="{$f->id}"
                                                    {if $editPage[$l->id]->all_options
                                                        && isset($editPage[$l->id]->all_options["features"])
                                                        && in_array($f->id, $editPage[$l->id]->all_options["features"])}checked{/if}>
                                                <label for="all_options_fet{$f->id}">{$f->name}</label>
                                            </div>
                                        </li>
                                    {/foreach}
                                </ul>
                                <h7 class="bottom-12 top-0 zFont-lg boldText">{zPageName ID="31"}</h7>
                                {assign var=opt_holders value=$zTools->zToolsGetAllHolders($zContent->language->id)}
                                <ul class="cleanList nextToEach bottom-10">
                                    {foreach from=$opt_holders item=h}
                                        <li class="padL-0 padB-0">
                                            <div>
                                                <input type="checkbox" id="all_options_hold{$h->id}"
                                                    name="all_options[holdersTo][]" value="{$h->id}"
                                                    {if $editPage[$l->id]->all_options
                                                        && isset($editPage[$l->id]->all_options["holders"])
                                                        && array_key_exists($h->id, $editPage[$l->id]->all_options["holders"])}checked{/if}>
                                                <label for="all_options_hold{$h->id}">{$h->name}</label>
                                            </div>
                                        </li>
                                    {/foreach}
                                </ul>
                                <h7 class="bottom-12 top-0 zFont-lg boldText">{zThis z="Filters"}</h7>
                                {$all_features = $zFeatureTools->zFeatureGetAll($zContent->language->id)}
                                {$fet_data = []}
                                {if $editPage[$l->id]->all_options && isset($editPage[$l->id]->all_options["filters"])}
                                    {$already_filters = $editPage[$l->id]->all_options["filters"]}
                                    {foreach from=$already_filters item=fe key=id_fe}
                                        {$fet_data[] = $id_fe}
                                        {$fet_data[] = $fe[0]}
                                    {/foreach}
                                {/if}
                                <div class="changez" id="handle_feature_ids">
                                    <div class="zGroup top-10 bottom-5 multipleParent" data-multi="{join(array_slice($fet_data, 2), ";")}" id="all_options_filters-top">
                                        <select class="zSelect zCategory select_feature" style="background-color: white">
                                            <option disabled>{zThis z="Choose..."}</option>
                                            {foreach from=$all_features item=item}
                                                <option value="{$item->id}" {if isset($fet_data[0]) && $fet_data[0] == $item->id}selected{/if}>{$item->name}</option>
                                            {/foreach}
                                        </select>
                                        <input class="zInput" name="all_options[filters][IDHERE][]" type="text" value="{if isset($fet_data[1])}{$fet_data[1]}{/if}">
                                        <div class="multiple back7 borderForm boldMin-1 padLR-20 text6 pointThis index-0">
                                            <div class="hollyMid"><i class="fas fa-plus"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <input  class="zSwitch" type="checkbox" name="is_product" id="is_product"
                                    {if $editPage[$l->id]->is_product}value="enabled" checked{/if}>
                                <label for="is_product">{zThis z="This is a product page"}</label>
                                <div class="zFont-xs">{zThis z="Determine whether the page is a product page or not."}</div>
                                <script>
                                $("#is_product").on("click",function(){
                                    if(this.checked) {
                                        $("#productFeatures").removeClass("displayNone");
                                    } else {
                                        $("#productFeatures").addClass("displayNone");
                                    }
                                });
                                </script>
                            </div>
                            <div id="productFeatures" class="{if $editPage[$l->id]->is_product}{else}displayNone {/if}back7 pad-15 top-15 rad-small">
                                <h7 class="bottom-12 top-0 zFont-lg boldText">{zPageName ID="20"}</h7>
                                {foreach from=$zFeatureTools->zFeatureGetAll($zContent->language->id) item=f}
                                    {if $f->type == "currency" || $f->multiple || $f->type == "checklist"}
                                        <h5 class="top-10 bottom--10">{$f->name}</h5>
                                    {/if}
                                    <div class="hiddenData displayNone">
                                        {$multiple = null}
                                        {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
                                            {if $editPage[$l->id]}
                                                {$data = $editPage[$l->id]->zPageGetFeature($l->id, $f->id)}{$featureData = ($data) ? $featureData : null}
                                                {if $f->multiple && gettype($featureData) == "array"}
                                                    {$multiple = $featureData}
                                                    {$a = array_shift($multiple)}
                                                    {if $f->type == "daterange"}
                                                        {$a = array_shift($multiple)}
                                                    {/if}
                                                    {$multiple = implode(";", $multiple)}
                                                {/if}
                                            {/if}
                                            <textarea name="feature[{$f->id}][{$l->id}]{if $f->multiple}[]{/if}"
                                                data-type="{$f->type}" autocomplete="off">
                                                {if $f->multiple && gettype($featureData) == "array"}{implode(";", $featureData)}{else}{$featureData}{/if}
                                            </textarea>
                                        {/foreach}
                                    </div>
                                    {if $f->multiple}<div class="changez variation">{/if}
                                    <div class="{if $f->type == "currency" && !$f->multiple}{else}zGroup{/if} top-15 {if $f->multiple}multipleParent{else}changez{/if}" id="fet-{$f->id}-{$l->id}-top"
                                        {if $f->multiple}data-multi="{$multiple}"{/if} {if $f->same}data-same="true"{/if}
                                        data-type="{$f->type}">
                                        {if $f->type != "currency" && !$f->multiple && $f->type != "checklist"}
                                        <label class="zAddon" for="fet-{$f->id}-{$l->id}">
                                            {$f->name}
                                        </label>
                                        {/if}
                                        {if $f->type == "date"}
                                            <input class="vanillaDate index-1 pad-10{if !$f->multiple} boldMin-1 rad-r-4{/if}"
                                                name="zFeature[{$f->id}][{$l->id}][]"
                                                id="fet-{$f->id}-{$l->id}" type="text" value="{if $f->multiple}{$featureData[0]}{else}{$featureData}{/if}">
                                        {elseif $f->type == "daterange"}
                                            <input type="text" name="zFeature[{$f->id}][{$l->id}][]" class="vanillaDaterange pad-10 rad-0 index-1"
                                                id="fet-{$f->id}-{$l->id}" value="{$featureData[0]} - {$featureData[1]}">
                                        {elseif $f->type == "option"}
                                            {if $f->multiple}
                                                {$optionN = $featureData[0]}
                                            {else}
                                                {$optionN = $featureData}
                                            {/if}
                                            <select class="zSelect" name="zFeature[{$f->id}][{$l->id}][]"
                                                id="fet-{$f->id}-{$l->id}" autocomplete="off">
                                                <option disabled>{zThis z="Choose..."}</option>
                                                {foreach from=$f->options item=option key=k}
                                                    <option value="{$k+1}" {if $optionN == $k+1}selected{/if}>{$option}</option>
                                                {/foreach}
                                            </select>
                                        {elseif $f->type == "number"}
                                            {if $f->multiple}
                                                {$optionN = $featureData[0]}
                                            {else}
                                                {$optionN = $featureData}
                                            {/if}
                                            <select class="zSelect" name="zFeature[{$f->id}][{$l->id}][]"
                                                id="fet-{$f->id}-{$l->id}" autocomplete="off">
                                                <option disabled>{zThis z="Choose..."}</option>
                                                {for $k=$f->number[0] to $f->number[1]}
                                                    <option value="{$k}" {if $optionN == $k}selected{/if}>{$k}</option>
                                                {/for}
                                            </select>
                                        {elseif $f->type == "checklist"}
                                            <ul class="cleanList nextToEach">
                                                {foreach from=$f->options item=option key=key}
                                                    <li style="padding-left: 0">
                                                        <div>
                                                            <input type="checkbox" id="fet-{$f->id}-{$l->id}-{$key+1}"
                                                                name="zFeature[{$f->id}][{$l->id}][]" value="{$key+1}"
                                                                {if isset($featureData) && in_array($key+1, $featureData)}checked{/if}>
                                                            <label for="fet-{$f->id}-{$l->id}-{$key+1}">{$option}</label>
                                                        </div>
                                                    </li>
                                                {/foreach}
                                            </ul>
                                        {elseif $f->type == "currency"}
                                            <input class="zInput padL-45 index-1 currencyType rad-r-4" name="zFeature[{$f->id}][{$l->id}][]"
                                                id="fet-{$f->id}-{$l->id}" type="text"
                                                value="{if $f->multiple}{$featureData[0]}{else}{$featureData}{/if}">
                                            <div class="floatingSpace font-25_6 padTB-7 padL-10 index-2 gray2">
                                                <i class="fa-solid {$f->currency->fontawesome}"></i>
                                            </div>
                                        {else}
                                            <input class="zInput index-1" name="zFeature[{$f->id}][{$l->id}][]"
                                                id="fet-{$f->id}-{$l->id}" type="text"
                                                value="{if $f->multiple}{$featureData[0]}{else}{$featureData}{/if}">
                                        {/if}
                                    </div>
                                    {if $f->multiple}</div>{/if}
                                {/foreach}
                                <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR top-20"></div>
                                <div class="zTog-variations pointThis">
                                    <h4 class="top-10 bottom-0 weight-400">{zThis z="Variations"}</h4>
                                    <span class="floatingTheRight">
                                        <i class="fas fa-chevron-down arrows zShow-variations"></i>
                                        <i class="fas fa-chevron-up arrows zShow-variations displayNone"></i>
                                    </span>
                                </div>
                                <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR top-10"></div>
                                <div id="variations" class="zShow-variations displayNone">
                                </div>
                                {foreach from=$zArea.PageEditFeature item=child}
                                    {$child}
                                {/foreach}
                            </div>
                        {/if}
                    </div>
                    <div class="col-4 colTop padL-10 padT-10" zMob-1024="padL-0">
                        <h6 class="bottom-12 top-0 font-1em">{zThis z="Status"}</h6>
                        <div>
                            <input class="zSwitch" type="checkbox" name="page_status" id="page_status"
                                {if $editPage[$l->id]->status || $zPage->id == 4}value="enabled" checked{/if}>
                            <label for="page_status">{zThis z="Page status"}</label>
                            <div class="zFont-xs">{zThis z="Determine whether the page should active or not."}</div>
                        </div>
                        <h6 class="bottom-12 top-20 font-1em">{zThis z="Subpage"}</h6>
                        <div>
                            <input class="zSwitch" type="checkbox" name="not_a_subpage" id="not_a_subpage"
                                {if !$editPage[$l->id]->isSubpage}value="enabled" checked{/if}>
                            <label for="not_a_subpage">{zThis z="Not a subpage."}</label>
                            <div class="zFont-xs">
                                {zThis z="Uncheck this switch, if you want this page to be a subpage of another."}</div>
                        </div>
                        <select class="zSelect pad-10 top-10 {if !$editPage[$l->id]->isSubpage}disabledInput{/if}"
                            id="change_subpage" name="change_subpage" autocomplete="off">
                            <option selected>{zThis z="Choose..."}</option>
                            {$zPageTools->zPageGetSubpageSelector($editPage[$l->id]->id, $zUser->id_lang_closest)|raw}
                        </select>
                        <script>
                            $("#not_a_subpage").change(function() {
                                $("#change_subpage").toggleClass("disabledInput");
                            });
                        </script>
                        <h6 class="bottom-0 top-20 font-1em">{zThis z="Category"}</h6>
                        {$zCategoryTools->zCategoryCheckboxes($zUser->id_lang_closest, $editPage[$zUser->id_lang_closest]->id)}
                    </div>
                    <div class="bottom-20 {if $zPage->id == 4}displayNone{/if}">
                        <h6 class="bottom-12 top-20 zFont-lg">{zThis z="Holders"}</h6>
                        <div class="col-12 back7 bottom-20 pad-20 centerText pointThis rad-small gray2" id="AddNewHolder">
                            {zThis z="Add a New Holder"}
                        </div>
                        <div id="dragulaAdd"
                            class="hideScroll col-4 colTop padR-20 zMob-padR-0 between-20 bottom-20 hideForAddTop"
                            style="display: none">
                            {assign var=holders value=$zTools->zToolsGetAllHolders($zUser->id_lang_closest)}
                            {include file="pages/admin/_partials/holderEdit.tpl"}
                        </div>
                        <div id="dragula" class="hideScroll hideRest col-12 colTop between-20">
                            {assign var=blocks value=$editPage[$zUser->id_lang_closest]->template->blocks}
                            {for $id_block=1 to $blocks}
                                <div class="dragula pad-20 padT-40 back7 rad-small between-20" zMob-768="pad-10 padT-40">
                                    {assign var=holders value=$editPage[$zUser->id_lang_closest]->zPageGetHolders($zUser->id_lang_closest, $id_block)}
                                    {include file="pages/admin/_partials/holderEdit.tpl" id_block=$id_block}
                                    <div class="blockTitle floatingSpace text6 zFont-sm boldText top-10 left-10">
                                        {zThis z="Block"} {$id_block}
                                    </div>
                                </div>
                            {/for}
                        </div>
                    </div>
                    <div class="ButtonPos2 whiteBack padB-10 zBottom-0 pos-sticky index-2" style="margin-top:24px; display:flex; gap:12px">
                        {if $zPage->id == 4}
                            <button id="save_and_edit" class="zButton primary save_and_edit" style="flex:1" zMob-590="zFont-sm pad-5">{zThis z="Save and edit the page"}</button>
                            <button class="zButton primary" style="flex:1" zMob-590="zFont-sm pad-5">{zThis z="Save and add a new page"}</button>
                        {else}
                            <button class="zButton primary block">{zThis z="Save"}</button>
                        {/if}
                    </div>
                </div>
            </form>
        </div>
    </div>
    {include file="_partials/modal.tpl" _mLabel=ForUpload _mTitle={zThis z="Error"}}
{/block}

{block name="zBottom" append}
    <!-- summernote -->
    <script src="{zLibrary id="summernote" file="assets/summernote-lite.min.js"}"></script>
    {if $zContent->language->id !== "1"}
        <script
            src="{zLibrary id="summernote" file="assets/lang/summernote-`$zContent->language->four_code`.min.js"}">
            
        </script>
    {/if}

    <!-- filepond plugins -->
    <script src="{zLibrary id="filepond" file="assets/filepond-plugin-file-validate-size.js"}"></script>
    <script src="{zLibrary id="filepond" file="assets/filepond-plugin-file-validate-type.js"}"></script>
    <script src="{zLibrary id="filepond" file="assets/filepond-plugin-file-rename.js"}"></script>
    <script src="{zLibrary id="filepond" file="assets/filepond-plugin-image-preview.js"}"></script>
    <script
        src="{zLibrary id="filepond" file="assets/filepond-plugin-media-preview/filepond-plugin-media-preview.min.js"}">
    </script>

    <!-- filepond -->
    <script
        src="{zLibrary id="filepond" file="assets/locale/`$zContent->language->four_code`.js"}">
        
    </script>
    <script src="{zLibrary id="filepond" file="assets/filepond.js"}"></script>

    <script>
    function dragulaEvery() {
        var containers = $(".dragula").toArray();

        // dragula affect: copy a holder from left column to right
        dragula([document.querySelector("#dragulaAdd"), containers], {
            isContainer: function(el) {
                return el.classList.contains("dragula");
            },
            copy: function(el, source) {
                return source === document.querySelector("#dragulaAdd");
            },
            accepts: function(el, target) {
                return target !== document.querySelector("#dragulaAdd");
            },
            moves: function(el, container, handle) {
                var searchPond = $(handle).closest(".filepond");
                var searchSummer = $(handle).closest(".note-editor");
                if (searchPond.length || searchSummer.length || handle.nodeName == "INPUT" ||
                    handle.classList.contains("filepond") || handle.classList.contains("blockTitle") ||
                    handle.classList.contains("multiple") || handle.classList.contains("minus")) {
                    return false;
                } else {
                    return true;
                }
            }
        }).on("drag", function(el) {
            // when dragging a holder we do not want the content to be visible
            el.querySelectorAll(".hideForAdd").forEach(function(value, i) {
                value.style.display = "none";
            });
        }).on("out", function(el, container, source) {
            // make the content visible again
            var hides = el.querySelectorAll(".hideForAdd");
            if ($(el).find(".fa-chevron-up").css("display") !== "none") {
                hides[1].style.display = "";
            }
            hides[0].style.display = "";

            var blockTitle = $(el).parent().find(".blockTitle");
            if (blockTitle.is(":first-child")) {
                blockTitle.remove();
                $(el).parent().append(blockTitle);
            }

            if (source.getAttribute("id") == "dragulaAdd") {
                el.setAttribute("update", "true");
            }
        }).on("dragend", function(el) {
            // the data attribute tells us the old modalNumber of our holder,
            // because on page load, holders on the left column has their own
            // modalNumber values, but when they are copied to the actual page,
            // we need to change it with a new modalNumber
            var data = el.getAttribute("data");

            if (el.getAttribute("update") == "true") {
                $(el).find(".zTog-downHolder" + data).removeClass("zTog-downHolder" + data).addClass(
                    "zTog-downHolder" + modalNumber);
                $(el).find(".zShow-downHolder" + data).removeClass("zShow-downHolder" + data).addClass(
                    "zShow-downHolder" + modalNumber);
                $(el).find(".zTog-imagesFor" + data).removeClass("zTog-imagesFor" + data).addClass(
                    "zTog-imagesFor" + modalNumber);
                $(el).find(".zShow-imagesFor" + data).removeClass("zShow-imagesFor" + data).addClass(
                    "zShow-imagesFor" + modalNumber);

                // time to update the modalNumber
                el.querySelectorAll(".zModal")[0].setAttribute("id", "modal" + modalNumber);
                el.querySelectorAll(".zModalLink")[0].setAttribute("href", "#modal" + modalNumber);
                el.classList.remove("zDestroy-holder" + data);
                el.classList.add("zDestroy-holder" + modalNumber);
                var remove = el.querySelectorAll("[class*=zRemove]")[0];
                remove.classList.remove("zRemove-holder" + data);
                remove.classList.add("zRemove-holder" + modalNumber);
                remove.setAttribute("zRemove", "false");

                // now lets increase the modalNumber value for the next arrival
                modalNumber = Number(modalNumber) + 1;
                el.setAttribute("update", "false");

                toggleParentNext($(el).find(".toggleParentNext"));
                selectanddeselect($(el));

                $(el).find(".note-editor").remove();
                summernoteStart($(el).find(".summernote"));
                $(el).find(".multiple").click(function() {
                    multiExists($(this));
                });
                $(el).find("[class*=-imagesFor]").each(function() {
                    var t = $(this);
                    t.attr("class", t.attr("class").replace("-imagesFor", "-imagesFor"+modalNumber+"-"));
                });
                $(el).find("[id^=partial--]").each(function() {
                    var t = $(this);
                    t.attr("id", t.attr("id").replace("partial--", "partial-"+modalNumber+"-"));
                    if (t.prev().length && t.prev().attr("for") && t.prev().attr("for").startsWith("partial--")) {
                        t.prev().attr("for", t.prev().attr("for").replace("partial--", "partial-"+modalNumber+"-"));
                    }
                });
            }

            // functions that need a rerun after a copy
            zRemove();
            zBetween();
            zTog();
            runFilePond();
            summernoteKeyup($(el).find(".note-editable"));
            storeCat();
        });
    }

    // this function helps storing the current entered data to hidden fields
    function storingData(now, zContent, parent) {
        // select main div for holders
        var dragula = parent ? parent : $("#dragula");

        // the zContent-classed are always holds the visible language info,
        // so we should select them
        var storeThis = dragula.find(".changez");
        if (storeThis.length) {
            storeThis.each(function(i, v) {
                // this is zContent-classed div
                var main = $(v);
                var all = main.find("[name^='" + zContent + "[']");
                var newAll = all;
                var loop = [all.eq(0)];
                var multi = loop[0].parent().hasClass("multipleParent") ? true : null;
                var type = main.attr("data-type") ? main.attr("data-type") : loop[0].parent().attr("data-type");

                if (main.attr("id") && main.attr("id") == "variationParent") {
                    var checkNames = [loop[0].attr("name")];
                    all.each(function(i) {
                        var name = $(this).attr("name");
                        if (!checkNames.includes(name)) {
                            checkNames.push(name);
                            loop.push(all.eq(i));
                        }
                    });
                }

                loop.forEach(function(cur) {
                    if (cur.length) {
                        // "now" value entered to this function stands for current language id
                        // and by defining "prev", we get the language id just before the language change
                        // on language change, we need to store the previous language info to hidden fields
                        var prev = cur.attr("name").replace(zContent + "[", "").replace("][]", "");
                        if (zContent == "zFeature") {
                            var hey = cur.attr("name").replace(zContent , "").replace("[]", "")
                            prev = hey.split("][").pop().replace("]", "");
                        }
                        var content = zContent.substring(1).toLowerCase();
                        if (zContent == "zFeature") {
                            var id = cur.attr("name").replace("[]", "");
                            content = content + "[" + id.replace("[]", "").substring(id.indexOf("[") + 1, id.lastIndexOf("][")) + "]";
                            var _zContent = content.replace("feature", "zFeature");
                        }
                        // this is the previous language's hidden field to store the data
                        var old = main.prev().find("[name^='" + content + "[" + prev + "]']");
                        // this is the current language's hidden field to set the data
                        var nowo = main.prev().find("[name^='" + content + "[" + now + "]']");
                    }
                    
                    if (old && old.length && nowo && nowo.length) {
                        // if the data is a multiple one.
                        if (multi || type == "featurelist" || type == "checklist") {
                            // if we have a "multiple" data for the partial.
                            // let's seperate them and put them into different fields.
                            var multiple = nowo.val().trim().split(";");
                            // if we have multiple intances for this partial,
                            // let's collect all the information into a single storing unit.
                            var calcVal = "";
                            if (main.attr("id") && main.attr("id") == "variationParent") {
                                newAll = all.filter(function(){
                                    return cur.attr("name") == $(this).attr("name");
                                });
                            }
                            newAll.each(function(i) {
                                if ((type == "featurelist" || type == "checklist") && !$(this).is(":checked")) {} else {
                                    calcVal = (calcVal === "" ? "" : calcVal + ";") + $(this).val().replace(/;/g, "%3B");
                                }
                            });
                        }
                        
                        if (type == "link") {
                            // if our data is a link.
                            old.val(cur.val() + ";" + cur.next().val());
                            main.prev().children().each(function() {
                                var already = $(this).val().split(";");
                                already[0] = cur.val();
                                already = already.join(";");
                                $(this).val(already);
                            });

                            nowo = nowo.val().split(";");

                            if (prev !== now) {
                                cur.val(nowo[0]);
                            }
                            cur.next().val(nowo[1]);
                            // if our data is an option.
                        } else if (type == "option" || type == "categorylist" || type == "date" || type == "featurelist" ||
                                type == "daterange" || type == "currency" || type == "number" || type == "checklist") {
                            main.prev().find("[name^='" + content + "'").each(function() {
                                $(this).val(multi || type == "featurelist" || type == "checklist" ? calcVal : cur.val());
                            });
                        } else {
                            // every other data types.
                            old.val(multi ? calcVal : cur.val());
                            if (prev !== now) {
                                // retrieve the current language's data from hidden field
                                if (multi || type == "images") {
                                    all.each(function(i) {
                                        var multiVal = multiple[i] ? multiple[i].replace(/%3B/g, ";") : "";
                                        $(this).val(multiVal);
                                        // if we have a summernote we also change its value from its object
                                        if ($(this).hasClass("summernote")) {
                                            // the way of doing it:
                                            $(this).next().find(".note-editable").html(multiVal);
                                        }
                                    });
                                } else {
                                    cur.val(nowo.val().trim());
                                    // if we have a summernote we also change its value from its object
                                    if (cur.hasClass("summernote")) {
                                        // the way of doing it:
                                        cur.next().find(".note-editable").html(nowo.val().trim());
                                    }
                                }
                            }
                        }
                    }

                    newAll.each(function() {
                        // finally update the zContent language id
                        $(this).attr("name", (_zContent ? _zContent : zContent) + "[" + now + "][]");
                    });
                });
            });
        }
    }

    function storeCat() {
        $(".zCategory").on("change", function() {
            var value = $(this).val();

            $(this).parent().prev().children().each(function() {
                $(this).val(value);
            });
        });
    }

    // this is to upload an image to server,
    // used both by summernote and filepond
    function uploadImage(image, summernote, filepond, e) {
        // create a new formdata
        var data = new FormData();
        // send the page id to server, because we will create a folder for it
        data.set("zPage", "{$editPage[$zUser->id_lang_closest]->id}");
        if (filepond) {
            data.set("filepond", "true");
        }
        data.set("langcode", "{$zContent->language->iso_code}");
        // send the file to server
        var newName = slug(image.name.replace(/\.[^/.]+$/, "")) + "." + image.name.replace(/^[^/.]+\./, "");
        var newFile = new File([image], newName, { type: image.type });
        data.append("fileToUpload", newFile);
        $.ajax({
            url: "{$zContent->srcFull["images"]}/upload.php",
            cache: false,
            contentType: false,
            processData: false,
            data: data,
            type: "POST",
            success: function(filename) {
                // this is an image tag to insert into a summernote after upload
                var image = $("<img>").attr("src", "{$zContent->srcFull["images"]}/uploads/{$editPage[$zUser->id_lang_closest]->id}/" + filename).addClass("img-fluid");
                if (summernote) {
                    // if a summernote uploaded the file, insert the image tag
                    summernote.summernote("insertNode", image[0]);
                } else if (filepond) {
                    var filepondID = e.detail.file.id;
                    $(filepond).find("#filepond--item-" + filepondID).find("legend").text(filename);
                    $(filepond).find("#filepond--item-" + filepondID).find(".filepond--file-info-main")
                        .text(filename);
                    updateFilepond(e);
                }
            },
            error: function(data) {
                // if upload gives an error,
                // woke the modalForUpload
                $("#modalForUpload").find(".zInside").text(data.responseText);
                window.location.assign("#modalForUpload");
            }
        });
    }

    // start the pond, filepond
    function runFilePond() {
        if ($(document.getElementById("dragula")).length) {
            document.getElementById("dragula").querySelectorAll(".filepond").forEach(function(v, i) {
                var loaded = $(v).prev();
                var value = v.previousElementSibling.value;
                var multi = loaded.attr("data-multi");
                if (value !== "") {
                    var files = [];
                    for (let i = 0; i < value.split(";").length; i++) {
                        files.push({
                            source: "{$zContent->src["images"]}/uploads/{$editPage[$zUser->id_lang_closest]->id}/"+value.split(";")[i],
                            options: {
                                type: "local"
                            }
                        });
                    }
                    var load = {
                        load: (uniqueFileId, load) => {
                            // you would get the file data from your server here
                            fetch(uniqueFileId)
                                .then(res => res.blob())
                                .then(load);
                        }
                    };
                }
                if (loaded.attr("data-filepond-loaded") !== "true") {
                    FilePond.create(v, {
                        allowImagePreview: true,
                        imagePreviewMaxFileSize: "500kb",
                        allowMultiple: (multi == "true" ? true : false),
                        allowReorder: (multi == "true" ? true : false),
                        maxFileSize: "25MB",
                        acceptedFileTypes: ["image/webp", "image/png", "image/jpg", "image/jpeg",
                            "image/gif", "video/mp4", "video/m4v", "video/quicktime", "video"
                        ],
                        fileValidateTypeDetectType: (source, type) => new Promise((resolve, reject) => {
                            // Do custom type detection here and return with promise
                            resolve(type);
                        }),
                        files: (files ? files : null),
                        server: (load ? load : null)
                    });
                }

                if (loaded.closest("#dragula").length) {
                    loaded.attr("data-filepond-loaded", true);
                }
            });

            // set filepond server
            FilePond.setOptions({
                server: "./",
            });

            filepondCallbacks();
        }
    }

    function updateFilepond(e) {
        var elem = $(e.detail.pond.element.get());
        // getting the files
        var files = e.detail.pond.getFiles();
        var finalOrder = [];

        files.forEach(function(item) {
            var filename = $(e.target).find("#filepond--item-" + item.id).find("legend").text();
            finalOrder.push(filename);
        });

        elem.closest(".top-20").prev().children().each(function() {
            $(this).val(finalOrder.join(";"));
        });
    }

    // callbacks for filepond
    function filepondCallbacks() {
        $("#dragula").find("div.filepond").each(function() {
            var firstID = $(this).find(".filepond--assistant").attr("id");

            if (!window.pondIDS.includes(firstID)) {
                // when a file added in a filepond, we will have to upload it
                // to server
                $(this).on("FilePond:processfilestart", function(e) {
                    // getting the files
                    var files = e.detail.pond.getFiles();
                    // calling the uploading service
                    uploadImage(e.detail.file.file, null, e.target, e);
                });

                $(this).on("FilePond:removefile", function(e) {
                    var filename = $(e.target).find("#filepond--item-" + e.detail.file.id).find("legend").text();
                    var remove_files = $("#remove_files");
                    var remove_files_array = remove_files.val().trim() !== "" ? remove_files.val().trim().split(";") : [];
                    remove_files_array.push(filename);
                    remove_files.val(remove_files_array.join(";"));
                    updateFilepond(e);
                });
                $(this).on("FilePond:reorderfiles", updateFilepond);
            }

            if (firstID) {
                window.pondIDS.push(firstID);
            }
        });
    }

    function toggleParentNext(element) {
        element.click(function() {
            $(this).find(".arrows").toggle();
            $(this).parent().next().toggle();
        });
    }

    // start all summernotes
    function summernoteStart(element, code) {
        // skip editors already started and elements of another document (after a page change in
        // the admin, Safari can still give elements of the loaded page: summernote fails on them)
        element = element.filter(function() {
            return this.ownerDocument === document && !$(this).next().hasClass("note-editor");
        });
        if (!element.length) {
            return;
        }
        element.summernote({
            lang: "{$zContent->language->four_code}",
            fontSizes: ['8', '9', '10', '11', '12', '14', '18', '24', '36', '48', '64', '82', '150'],
            toolbar: [
                // [groupName, [list of button]]
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['font', ['strikethrough', 'superscript', 'subscript']],
                ['fontname', ['fontname', 'fontsize', 'color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['picture', ['picture', 'link', 'video', 'table']],
                ['view', ['fullscreen', 'codeview']],
            ],
            tabsize: 1,
            callbacks: {
                onImageUpload: function(files) {
                    for (let i = 0; i < files.length; i++) {
                        uploadImage(files[i], $(this));
                    }
                }
            },
        });

        // if we have a multiple on our summernote, we should add a "+"
        // button for users to add multiple summernotes.
        element.each(function() {
            var el = $(this);
            if (code) {
                el.summernote("code", code);
            }
            // appending the "+" button to toolbar of summernote.
            if (el.parent().hasClass("multipleParent")) {
                el.next().find(".note-toolbar").append(
                    "<div class='multiple floatingTheRight pointThis row-12 back7 text6' style='padding:8px 15px;border-top-right-radius:5px;border-left: 1px solid var(--zFormBorderColor);font-size:18px'><div class='hollyMid'><i class='fas fa-plus'></i></div></div>"
                );
            }
        });
    }

    // when a user writes on summernote, update the hidden textarea as well
    function summernoteKeyup(element) {
        element.keyup(function() {
            var value = $(this).prop("innerHTML");
            $(this).closest(".note-frame").prev().html(value);
        });
    }

    function doubleSummer(element, code) {
        // create a new one.
        summernoteStart(element, code);
        // bind (with ".on()") the keyup event to summernote with the textarea.
        summernoteKeyup(element);
        element.next().find(".note-toolbar").find(".fas").removeClass("fa-plus").addClass("fa-minus");
    }

    function multipleClick(element) {
        var t = $(element);
        if (t.parent().parent().prev().hasClass("summernote")) {
            t.parent().parent().parent().remove();
        } else {
            t.parent().remove();
        }
    }

    function multiExists(object, onstart) {
        // let's get this first.
        var t = object.parent().hasClass("note-toolbar") ? object.parent().parent() : object;

        if (t.parent().hasClass("variation")) {
            if (t.parent().parent().attr("id") != "variations") {
                var variations = $("#variations");
                variations.append(t.parent().prev().prev())
                    .append(t.parent().prev())
                    .append(t.parent());
            }
        }

        // clone the partial, because we are going to multiply it.
        var o = onstart ? t : t.parent();
        var parent = o.clone();
        parent.find(".datepicker-dropdown").remove();
        parent.find("input, textarea, select").not(".vanillaDate, .vanillaDaterange").val("");
        var range_last = o.parent().children().last().find(".vanillaDaterange");
        var range_cur = parent.find(".vanillaDaterange");
        if (range_cur.length && range_last.last) {
            range_cur.val(range_last.val().split(" - ")[1] + " - " + range_last.val().split(" - ")[1]);
        }
        var date_last = o.parent().children().last().find(".vanillaDate");
        var date_cur = parent.find(".vanillaDate");
        if (date_cur.length && date_last.last) {
            date_cur.val(date_last.val().split(" - ")[1]);
        }
        // find the plus (multiple) button and turn into
        // minus (remove) button.
        parent.find(".fas").removeClass("fa-plus").addClass("fa-minus");

        var multiple = t.attr("data-multi") ? t.attr("data-multi").split(";") : null;
        parent.removeAttr("data-multi");

        parent.find(".note-editor").remove();
        var cur = parent.find("input, textarea, select").eq(0);

        // if we have a summernote we should double it.
        if (!onstart && cur.hasClass("summernote")) {
            doubleSummer(cur)
        }

        parent.find(".multiple").click(function() {
            multipleClick(this);
        });

        if (onstart) {
            if (multiple && multiple[0]) {
                var used = [];
                multiple.forEach(function(item, x) {
                    if (used[x] && used[x] == "used") {} else {
                        var inside = parent.clone();
                        var detect = inside.find("input, textarea, select");
                        // if we have a summernote we also change its value from its object.
                        if (detect.eq(0).hasClass("summernote")) {
                            doubleSummer(detect.eq(0), item.replace(/%3B/g, ";"));
                        }
                        detect.eq(0).val(item);
                        used[x] = "used";
                        if (detect.eq(1).length && multiple[x+1]) {
                            detect.eq(1).val(multiple[x+1]);
                            used[x+1] = "used";
                        }
                        inside.find(".multiple").click(function() {
                            multipleClick(this);
                        });
                        ifExistsPlus(inside, 1);
                        if (inside.find(".vanillaDaterange").length) {
                            if (!(x & 1)) {
                                inside.find(".vanillaDaterange").val(item + " - " + multiple[x+1]);
                                t.parent().append(inside);
                            }
                        } else {
                            t.parent().append(inside);
                        }
                        createDatepickers(inside.find(".vanillaDate"), true);
                        createDatepickers(inside.find(".vanillaDaterange"), false);
                    }
                });
            }
        }

        handle_feature_ids();
        
        if (!onstart) {
            createDatepickers(parent.find(".vanillaDate"), true);
            createDatepickers(parent.find(".vanillaDaterange"), false);

            ifExistsPlus(parent, 1);
            t.parent().parent().append(parent);
        }
    }

    // this is the modal number, each holder has a cross button,
    // to remove the holder itself, so they all need a unique id
    var modalNumber = "{$modalNumber}";

    function createDatepickers(objects, single) {
        // create datepickers
        objects.each(function(i) {
            $(this).calentim({
                format: "{$z->date_js|upper}", {* calentim reads moment tokens: dd.mm.yyyy is DD.MM.YYYY *}
                singleDate: single,
                calendarCount: single ? 1 : 2, {* a date: one calendar; a date range: two *}
                startEmpty: true,
                showHeader: false,
                showFooter: false,
                showClean: true,
                cleanLabel: "{zThis z="Clean dates"}",
                showTimePickers: false,
                autoCloseOnSelect: true,
                locale: '{$zContent->language->iso_code}',
                startOnMonday: true,
                showOn: "bottom",
                autoAlign: true,
                cancelLabel: "{zThis z="Cancel"}",
                applyLabel: "{zThis z="Ok"}",
                isHotelBooking: true,
                continuous: true,
                startEmpty: true,
                minSelectedDays: 1
            });
        });
    }

    // if the current div's id exists on the page,
    // assign a new id to it, by adding a number at the end
    function ifExistsPlus(elem, number, range) {
        var id = elem.attr("id");

        if (!$("#"+id+"-"+number).length) {
            elem.attr("id", id + "-" + number);
            elem.find("label").attr("for", id.replace("-top", "") + "-" + number);
            elem.find("input, textarea, select").eq(0).attr("id", id.replace("-top", "") + "-" + number);
        } else {
            ifExistsPlus(elem, number+1);
        }
    }

    function handleVariations() {
        var variations = $("#variations");
        var varNumber = variations.find(".variation").first().children().length;

        var inside = "";
        variations.find(".hiddenData").each(function() {
            inside = inside + this.innerHTML;
            $(this).remove();
        });
        variations.prepend("<div id='variationParent' class='changez'>")
            .prepend("<div class='hiddenData displayNone'>" + inside + "</div>");
        
        var varPar = variations.find("#variationParent");
        for (let i = 1; i < (varNumber+1); i++) {
            varPar.append("<div id='variation-"+i+"'>");
        }
        
        variations.find(".variation").each(function(i) {
            var t = $(this);
            var evenodd = "odd";
            t.children().each(function(a) {
                var type = $(this).attr("data-type");
                var varChild = varPar.find("#variation-"+(a+1)).addClass("multipleParent");
                var style = varChild.children().length == 0 ? "" : "padding-left:5px;";
                var childIn = $("<div class='"+(type == "daterange" ? "col-4" : "col-2")+" noColMobile' style='"+style+"'></div>").append(t.prev().clone()).append($(this));
                childIn.find("h5").css({
                    "white-space": "nowrap",
                    overflow: "hidden",
                    "text-overflow": "ellipsis"
                })
                varChild.append(childIn);
            });
            t.prev().remove();
            t.remove();
        });
        var vars = varPar.find("[id^=variation-]");
        vars.each(function(i) {
            $(this).append("<div class='multiple back5 color-white pointThis rad-small centerText'"
                + " style='padding:5px;margin-top:10px;font-size:18px'><i class='fas fa-" + (i == 0 ? "plus" : "minus") + "'></i></div>")
                .append("<div class='borderForm boldMin-1 boldNoB boldNoL boldNoR top-20'></div>");
            $(this).find(".multiple").click(function() {
                if (i == 0) {
                    multiExists($(this));
                } else {
                    multipleClick(this);
                }
            });
        });
    }

    function handle_feature_ids() {
        $("#handle_feature_ids").children().each(function() {
            var th = $(this);
            var id = th.find("option").filter(":selected").val();
            var input = th.find("input");
            input.attr("name", input.attr("name").replace(/all_options\[filters\]\[[^\]]+\]/g, "all_options[filters][" + id + "]"));
        });
    }

    function selectanddeselect(el) {
        var selectAll = (el && el.length) ? el.find(".selectAll") : $(".selectAll");
        selectAll.click(function() {
            $(this).parent().next().next().find("input[type='checkbox']").prop("checked", true);
        });

        var deselectAll = (el && el.length) ? el.find(".deselectAll") : $(".deselectAll");
        deselectAll.click(function() {
            $(this).parent().next().next().find("input[type='checkbox']").prop("checked", false);
        });
    }

    function zPageJS() {
        console.log("hey");
        if ($(".save_and_edit").length) {
            $(".save_and_edit").click(function() {
                $("#save_and_edit").attr("clicked", true);
            });
        }

        toggleParentNext($(".toggleParentNext"));
        selectanddeselect();

        dragulaEvery();

        // on language change
        $("#change_lang").change(function() {
            // lets get new language code
            var now = $(this).val();

            // we should store newly added data to the hidden fields
            storingData(now, "zContent");
            storingData(now, "zFeature", $("#productFeatures"));

            // hide other language fields, bring the selected language
            $(".divFor").css("display", "none");
            $(".divFor" + now).css("display", "block");
        });

        summernoteStart($(".summernote"));
        summernoteKeyup($(".note-editable"));
        storeCat();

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

        window.pondIDS = [];

        runFilePond();
        
        // eCommercial options.
        createDatepickers($(".vanillaDate"), true);
        createDatepickers($(".vanillaDaterange"), false);

        // if we have a multiple button on a partial of the zHolder,
        // let's assign a click function to it.
        $(".multiple").click(function() {
            multiExists($(this));
        });
        if ($(".multipleParent").length) {
            $(".multipleParent").each(function() {
                multiExists($(this), true);
            });
            if ($(".variation").length) {
                handleVariations();
            }
        }

        // add new holder button
        $("#AddNewHolder").click(function() {
            // first we want the user to be at the zHolders section,
            // so animate the screen to there.
            $([document.documentElement, document.body]).animate({
                scrollTop: $(this).offset().top - 100
            }, 500);

            // get dragula DOM elements.
            var dragula = $("#dragula");
            var dragulaAdd = $("#dragulaAdd");

            // display the dragulaAdd, which holds all zHolders in waiting.
            dragulaAdd.toggle();
            // but when the dragulaAdd opens, we shoul decrease the width of
            // the dragula side, because dragulaAdd comes from left.
            dragula.toggleClass("col-8").toggleClass("col-12");
            // when there are lots of zHolders on an ultimate Z, dragulaAdd element's
            // height becomes too long, so we calculate a height based on the device height.
            // and give that height to both dragula and dragulaAdd.
            var calcPX = ($(window).width() > 1024) ?
                ($(window).height() - 180 - $(this).height() - $(".ButtonPos2").height() + "px") :
                "40vh";

            // if dragulaAdd is open.
            if (dragulaAdd.css("display") !== "none") {
                // how many zHolders we currently have on the zPage?
                var count = dragula.children().length;
                var newHeight = (dragulaAdd.height() - ((count - 1) * 20)) / count;
                dragula.children().css("min-height", newHeight);
                dragulaAdd.css({
                    "height": calcPX,
                    "overflow": "scroll"
                });
                dragula.css({
                    "height": calcPX,
                    "overflow": "scroll"
                });
            } else {
                dragula.children().css("min-height", "100%");
                dragula.css("height", "auto");
            }
        });

        // submit form functions
        $("#zPage-edit-form").submit(function(e) {
            e.preventDefault();
            var now = $("#change_lang").val();
            storingData(now, "zContent");
            storingData(now, "zFeature", $("#productFeatures"));
            storeCat();
            handle_feature_ids();

            var form = $(this).clone();
            if (form.find("select")) {
                form.find("select").each(function() {
                    var name = $(this).attr("name");
                    var value = $("[name='" + name + "'] option").filter(":selected").val();
                    $(this).val(value);
                });
            }
            form.find("#dragulaAdd").remove();
            form.find("[name^='zContent[']").remove();
            form.find("[name^='multipleDive[']").remove();
            $("#dragula").children().each(function(i) {
                var z = $("<input>")
                    .attr("name", "block" + i).val($(this).children().length - 1);
                form.append(z);
            });
            form.find("input[name='filepond']").remove();
            var post_url = form.attr("action");
            var post_data = form.serialize();

            var save_and_edit = form.find("#save_and_edit");

            if (save_and_edit.attr("clicked") && save_and_edit.attr("clicked") == "true") {
                form.append("<input name='save_and_edit'>");
                post_data = form.serialize();
                ajax_request("POST", post_url, post_data, function(data) {
                    save_and_edit.removeAttr("clicked");
                    $("#save_and_edit").removeAttr("clicked");
                    if (data["type"] !== "success" || !data["id_page"]) { return; }
                    // open the editor of the new page without leaving the admin (holders appear there)
                    var editUrl = location.origin + location.pathname.replace(/create\/?$/, "edit/index.php") + "?id_page=" + data["id_page"];
                    window.history.pushState({}, "", editUrl);
                    updatePage(editUrl);
                });
            } else {
                ajax_request("POST", post_url, post_data, function(data) {
                    // "Save and add a new page": an empty form for the next page
                    if (data["type"] === "success" && /\/create\/?$/.test(location.pathname)) {
                        updatePage(location.href);
                        return;
                    }
                    $("#pageAddress").load(window.location.href + " #pageAddress > *");
                    $("#navig").load(window.location.href + " #navig > *", function() {
                        $("#navig").find("a").click(magicLinks);
                    });
                    if (typeof window.zFormAfterSubmit == "function") {
                        window.zFormAfterSubmit();
                    }
                });
            }
        });
    }
    </script>
{/block}