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
    {* "Templates" (35) is shown right before "Holders" (31) *}
    {$subpages = $zPage->zPageGetSubpages($zContent->language->id)}
    {$ordered = array()}
    {$templatesPage = null}
    {foreach from=$subpages item=sub}{if $sub->id == 35}{$templatesPage = $sub}{/if}{/foreach}
    {foreach from=$subpages item=sub}
        {if $sub->id == 31 && $templatesPage}{$ordered[] = $templatesPage}{/if}
        {if $sub->id != 35}{$ordered[] = $sub}{/if}
    {/foreach}
    {if $templatesPage && !in_array($templatesPage, $ordered, true)}{$ordered[] = $templatesPage}{/if}

    <div class="left--10 right--10">
    {foreach from=$ordered item=sub}
        <div class="zCol-3 padLR-10 bottom-20" zMob-1000="zCol-4" zMob-600="zCol-6">
            <a href="{zPageUrl ID=$sub->id}" class="animation">
                <div class="whiteBack rad-big pad-20 zFont-md centerText">
                    {if $sub->id == 18}
                    <i class="fa-solid fa-circle zFont-2xl padB-10 gray2"></i>
                    {elseif $sub->id == 31}
                    <i class="fa-solid fa-rectangle-list zFont-2xl padB-10 gray2"></i>
                    {elseif $sub->id == 35}
                    <i class="fa-solid fa-table-columns zFont-2xl padB-10 gray2"></i>
                    {/if}
                    <h4 class="zFont-lg top-0 bottom-0 boldText">{$sub->name}</h4>
                </div>
            </a>
        </div>
    {/foreach}
    </div>
{/block}
