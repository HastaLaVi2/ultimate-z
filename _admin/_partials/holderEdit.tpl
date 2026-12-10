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

{foreach from=$holders item=holder}
    <div class="zDestroy-holder{$modalNumber} grayBack1 pad-40 zMob-pad-20 rad-small boldMin-1"
        style="border-color: var(--zFormBorderColor)" data="{$modalNumber}">
        <h6 class="bottom--10 top--10 left--10 right--10 font-1_5em thinText">
            {$holder->name}
        </h6>
        <div class="zModal" id="modal{$modalNumber}">
            <div class="zCancel" href="#"></div>
            <div class="zModalContent rad-big">
                <div class="pad-20">
                    <div class="modal-header bg-primary">
                        <h5 class="top-0 bottom-0 font-18">
                            {zThis z="Delete Holder"}
                        </h5>
                    </div>
                    <div class="gray2 font-15 padTB-20">
                        {zThis z="Are you sure you want to delete this holder?"}
                    </div>
                    <div class="rightText">
                        <span class="zButton pointThis padR-5 boldText backTrans boldMin-0 sweet font-16" href="#">
                            {zThis z="Close"}
                        </span>
                        <a class="zButton zHov-zShadow5 primary sweet font-16 zRemove-holder{$modalNumber}" href="#">
                            <span>{zThis z="Accept"}</span>
                        </a>
                    </div>
                </div>
            </div>
            <script>
            $("#modal{$modalNumber} .backTrans, #modal{$modalNumber} .zCancel").on("click", function(event) {
                var scroll = document.documentElement.scrollTop;
                window.location.replace("#");
                window.scrollTo({
                    top: scroll,
                    left: 0,
                    behavior: "instant",
                });
            });
            </script>
        </div>
        <div class="text5 font-25 floatingTheRight pad-32 zMob-pad-20 index-10 top--10 right--10 hideForAdd">
            <span class="pointThis toggleParentNext">
                <i class="fas fa-chevron-down arrows" style="display:none"></i>
                <i class="fas fa-chevron-up arrows"></i>
            </span>
            <a href="#modal{$modalNumber}" class="zModalLink">
                <i class="fas fa-times"></i>
            </a>
        </div>
        <div class="padT-20 hideForAdd">
            <input name="id_holder[]" type="text" value="{$holder->id}" class="displayNone">
            <input name="id_page_holder[]" type="text" value="{$holder->id_page_holder}" class="displayNone">
            {foreach from=$holder->partials key=id item=partial}
                <div>
                    {if $partial['name']}<h5 class="bottom--15 gray2 inLine">{$partial['name']}</h5>{/if}
                    {if $partial['type'] == 'checklist'}
                        <span class="padL-10 font-13 pointThis text3 selectAll">[{zThis z="Select all"}]</span>
                        <span class="padL-10 font-13 pointThis text3 deselectAll">[{zThis z="Deselect all"}]</span>
                    {/if}
                </div>
                {$multiple = null}
                {if isset($partial['content']) && (isset($partial['multiple']) || $partial['type'] == 'link')}
                    {$content = $partial['content'][0]}
                    {$multiple = $partial['content']}
                    {$a = array_shift($multiple)}
                    {if $partial['type'] == "link"}
                        {$a = array_shift($multiple)}
                    {/if}
                    {$multiple = implode(";", $multiple)}
                {else}
                    {$content = (isset($partial['content'])) ? $partial['content'] : ""}
                {/if}
                <div class="hiddenData displayNone">
                    {foreach from=$zTools->zToolsGetAllLangs(true) item=l}
                        {if $editPage[$l->id]}
                        {assign var=h value=$editPage[$l->id]->zPageGetHolder($l->id, $holder->id, ((isset($id_block)) ? $id_block : null), $holder->order)}
                        {/if}
                        <textarea
                            name="{if $h->partials[$id]['type'] == 'image' || $h->partials[$id]['type'] == 'images'}images{else}content{/if}[{$l->id}][]"
                            data-type="{$h->partials[$id]['type']}" autocomplete="off">
                                {if isset($partial['content']) && (isset($partial['multiple']) ||
                                    $partial['type'] == 'link' || $partial['type'] == 'images' ||
                                    $partial['type'] == 'featurelist' || $partial['type'] == 'checklist')}
                                    {implode(";", $h->partials[$id]['content'])}
                                {else}
                                    {if $h->partials[$id]['type'] == 'categorylist' || $h->partials[$id]['type'] == 'feature'}
                                        {(isset($h->partials[$id]['content'])) ? $h->partials[$id]['content']->id : ""}
                                    {else}
                                        {(isset($h->partials[$id]['content'])) ? $h->partials[$id]['content'] : ""}
                                    {/if}
                                {/if}
                        </textarea>
                    {/foreach}
                </div>
                {if isset($partial['multiple'])}<div class="changez">{/if}
                <div id="partial-{$holder->id_page_holder}-{$id}-{$l->id}-top"
                    class="top-20{if isset($partial['multiple'])} multipleParent{else} changez{/if}
                    {if $partial['type'] == 'link' || $partial['type'] == 'option' || (($partial['type'] == 'option' || $partial['type'] == 'input') && isset($partial['multiple']))} zGroup{/if}"
                    {if isset($partial['multiple'])}data-multi="{$multiple|replace:'"':'&quot;'}"{/if} data-type="{$partial['type']}">
                    {if $partial['type'] == "no"}
                    {elseif $partial['type'] == "input"}
                        <input name="zContent[{$zUser->id_lang_closest}][]" type="text"
                            class="top-0 index-1 bottom-0 back-white page-title padL-45" value="{$content|escape:"html"}"
                            autocomplete="off" id="partial-{$holder->id_page_holder}-{$id}-{$l->id}">
                        <div class="floatingSpace font-25_6 padTB-13 padL-10 gray2 index-1">
                            <i class="far fa-square"></i>
                        </div>
                    {elseif $partial['type'] == "image"}
                        <input id="partial-{$holder->id_page_holder}-{$id}-{$l->id}" name="zContent[{$zUser->id_lang_closest}][]" class="displayNone" value="{$content}" autocomplete="off">
                        <input type="file" class="filepond" autocomplete="off">
                    {elseif $partial['type'] == "images"}
                        <div class="zTog-imagesFor{$modalNumber}-{$id} pad-10 rad-small pointThis" style="background:#f0efee">
                            <div class="zShow-imagesFor{$modalNumber}-{$id}">{zThis z="Click to upload your media."}</div>
                            <div class="zShow-imagesFor{$modalNumber}-{$id} displayNone">{zThis z="Hide upload panel."}</div>
                        </div>
                        <div class="displayNone zShow-imagesFor{$modalNumber}-{$id} _top--5">
                            <div class="floatingSpace widthAll height-10 boldMin-1 boldSoG2 boldNoL boldNoR boldNoB index-10"
                                style="background:#f0efee"></div>
                            <input id="partial-{$holder->id_page_holder}-{$id}-{$l->id}" name="zContent[{$zUser->id_lang_closest}][]" class="displayNone" value="{if $content}{implode(";", $content)}{/if}" data-multi="true" autocomplete="off">
                            <input type="file" class="filepond" autocomplete="off">
                        </div>
                    {elseif $partial['type'] == "categorylist" || $partial['type'] == "feature"}
                        {if $partial['type'] == "categorylist"}
                            {$all = $zCategoryTools->zCategoryGetAll($zContent->language->id)}
                        {else}
                            {$all = $zFeatureTools->zFeatureGetAll($zContent->language->id)}
                        {/if}
                        <select class="pad-10 top-0 bottom-0 zCategory" name="zContent[{$zUser->id_lang_closest}][]"
                            style="background-color: white" id="partial-{$holder->id_page_holder}-{$id}-{$l->id}">
                            <option disabled>{zThis z="Choose..."}</option>
                            {foreach from=$all item=item}
                                <option value="{$item->id}" {if isset($item->id) && $content->id == $item->id}selected{/if}>{$item->name}</option>
                            {/foreach}
                        </select>
                    {elseif $partial['type'] == "link"}
                        <label class="back7 borderForm boldMin-1 boldNoR pad-16 text6" for="partial-{$holder->id_page_holder}-{$id}-{$l->id}">
                            {zThis z="Link"}
                        </label>
                        <input id="partial-{$holder->id_page_holder}-{$id}-{$l->id}" name="zContent[{$zUser->id_lang_closest}][]" type="text" class="zLink1 back-white top-0 bottom-0"
                            placeholder="{zThis z="Link"}" value="{$partial['content'][0]}" autocomplete="off">
                        <input type="text" class="zLink2 back-white top-0 bottom-0" placeholder="{zThis z="Button"}"
                            value="{$partial['content'][1]}" autocomplete="off">
                    {elseif $partial['type'] == "option"}
                        <label class="back7 borderForm boldMin-1 boldNoR pad-10 text6" for="partial-{$holder->id_page_holder}-{$id}-{$l->id}">
                            {zThis z="Choose..."}
                        </label>
                        <select class="zSelect index-1 pad-10 top-0 bottom-0" style="background-color:white"
                            name="zContent[{$zUser->id_lang_closest}][]" id="partial-{$holder->id_page_holder}-{$id}-{$l->id}">
                            {foreach from=$partial["options"] key=key item=option}
                                <option value="{$key+1}" {if ($key+1) == $content}selected{/if}>{$option}</option>
                            {/foreach}
                        </select>
                    {elseif $partial['type'] == "featurelist"}
                        {assign var=features value=$zFeatureTools->zFeatureGetAll($zContent->language->id)}
                        <ul class="cleanList nextToEach bottom-10">
                            {foreach from=$features item=f}
                                <li style="padding-left: 0">
                                    <div>
                                        <input type="checkbox" id="partial-{$holder->id_page_holder}-{$f->id}-{$l->id}"
                                            name="zContent[{$zUser->id_lang_closest}][]" value="{$f->id}"
                                            {if isset($partial['content']) && in_array($f->id, $partial['content'])}checked{/if}>
                                        <label for="partial-{$holder->id_page_holder}-{$f->id}-{$l->id}">{$f->name}</label>
                                    </div>
                                </li>
                            {/foreach}
                        </ul>
                    {elseif $partial['type'] == "checklist"}
                        <ul class="cleanList nextToEach bottom-10">
                            {foreach from=$partial["options"] key=key item=option}
                                <li style="padding-left: 0">
                                    <div>
                                        <input type="checkbox" id="partial-{$holder->id_page_holder}-{$id}-{$key+1}-{$l->id}"
                                            name="zContent[{$zUser->id_lang_closest}][]" value="{$key+1}"
                                            {if isset($partial['content']) && in_array($key+1, $partial['content'])}checked{/if}>
                                        <label for="partial-{$holder->id_page_holder}-{$id}-{$key+1}-{$l->id}">{$option}</label>
                                    </div>
                                </li>
                            {/foreach}
                        </ul>
                    {else}
                        <textarea class="summernote" name="zContent[{$zUser->id_lang_closest}][]"
                            autocomplete="off" id="partial-{$holder->id_page_holder}-{$id}-{$l->id}">{$content}</textarea>
                    {/if}
                    {if ($partial['type'] == 'option' || $partial['type'] == 'input') && isset($partial['multiple'])}
                        <div class="multiple back7 borderForm boldMin-1 padTB-10 padLR-20 text6 pointThis index-0">
                            <div class="hollyMid"><i class="fas fa-plus"></i></div>
                        </div>
                    {/if}
                </div>
                {if isset($partial['multiple'])}</div>{/if}
            {/foreach}
        </div>
    </div>
    {assign var=modalNumber value=$modalNumber+1 scope="global"}
{/foreach}