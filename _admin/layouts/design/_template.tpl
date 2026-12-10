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
    {$codeUrl = $zContent->srcFull["_main"]|cat:"_admin/code/?open="}
    {$templatesShown = false}
    <div class="left--10 right--10">
    {foreach from=$zPage->zPageGetSubpages($zContent->language->id) item=sub}
        {if $sub->id == 31 && !$templatesShown}
            {* the templates box comes right before the holders *}
            {$templatesShown = true}
            {include file="{$zContent->src["admin"]}/layouts/design/_templatesBox.tpl"}
        {/if}
        <div class="zCol-3 padLR-10" zMob-1000="zCol-4" zMob-600="zCol-6">
            <a href="{zPageUrl ID=$sub->id}" class="animation">
                <div class="whiteBack rad-big pad-20 font-16 centerText">
                    {if $sub->id == 18}
                    <i class="fa-solid fa-circle font-30 padB-10 gray2"></i>
                    {elseif $sub->id == 31}
                    <i class="fa-solid fa-rectangle-list font-30 padB-10 gray2"></i>
                    {/if}
                    <h4 class="font-19 top-0 bottom-0 boldText">{$sub->name}</h4>
                </div>
            </a>
        </div>
    {/foreach}
    {if !$templatesShown}
        {include file="{$zContent->src["admin"]}/layouts/design/_templatesBox.tpl"}
    {/if}
    </div>
    <div style="clear:both"></div>

    <div id="zTemplatesPanel" class="whiteBack rad-big pad-20 font-16 top-20" style="display:none">
        <h4 class="font-19 top-0 text4 boldText">{zThis z="Templates"}</h4>
        <table class="zTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>{zThis z="Name"}</th>
                    <th>{zThis z="File"}</th>
                    <th>{zThis z="Code"}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>—</td>
                    <td>{zThis z="Main Layout"}</td>
                    <td><code>_templates/_main.tpl</code></td>
                    <td>
                        <a href="{$codeUrl}_templates/_main.tpl" target="_blank" rel="noopener" class="zButton forceLink zHov-zShadow5 primary sweet">
                            <i class="fas fa-code right-5"></i>{zThis z="Edit Code"}
                        </a>
                    </td>
                </tr>
                {foreach from=$zTools->zToolsGetTemplateList($zContent->language->id) item=t}
                    <tr>
                        <td>{$t->id}</td>
                        <td>{$t->name}</td>
                        <td><code>{$t->file}</code>{if !$t->exists} <span class="text2">({zThis z="file not found"})</span>{/if}</td>
                        <td>
                            <a href="{$codeUrl}{$t->file}" target="_blank" rel="noopener" class="zButton forceLink zHov-zShadow5 primary sweet">
                                <i class="fas fa-code right-5"></i>{zThis z="Edit Code"}
                            </a>
                        </td>
                    </tr>
                {/foreach}
            </tbody>
        </table>
    </div>
{/block}
