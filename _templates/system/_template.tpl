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
    {include file="{$zContent->src["holders"]}/validate.tpl"}
{/block}

{block name="zBodyClasses"}back7{/block}

{block name="zContent" append}
{if $zPage->id == "998"}
{elseif $zPage->id == "999"}
<div class="pad-50">
    <form id="zUser-create-form" class="zForm width-500 horMid rad-20 whiteBack pad-20" method="POST" role="form" action="{$zContent->base_uri}">
        <div class="zGroup">
            <label class="zAddon" for="name">
                {zThis z="Name"}
            </label>
            <input type="text" id="name" name="name" class="zInput">
        </div>
        <div class="help-box top-10 bottom-10 rad-4"></div>
        <div class="zGroup">
            <label class="zAddon" for="surname">
                {zThis z="Surname"}
            </label>
            <input type="text" id="surname" name="surname" class="zInput">
        </div>
        <div class="help-box top-10 bottom-10 rad-4"></div>
        <div class="zGroup">
            <label class="zAddon" for="rank">
                {zThis z="Rank"}
            </label>
            <select name="rank" class="zSelect" id="rank">
                <option disabled>{zThis z="Choose..."}</option>
                {$zTools->zToolsGetRanks($zContent->language->id)|raw}
            </select>
        </div>
        <div class="help-box top-10 bottom-10 rad-4"></div>
        <div class="zGroup">
            <label class="zAddon" for="email">
                {zThis z="Email"}
            </label>
            <input type="text" id="email" name="email" class="zInput">
        </div>
        <div class="help-box top-10 bottom-10 rad-4"></div>
        <div class="zGroup">
            <label class="zAddon" for="password">
                {zThis z="Password"}
            </label>
            <input type="password" id="password" name="password" class="zInput">
        </div>
        <div class="help-box top-10 bottom-10 rad-4"></div>
        <div class="zGroup">
            <label class="zAddon" for="confirm_password">
                {zThis z="Confirm Password"}
            </label>
            <input type="password" id="confirm_password" name="confirm_password" class="zInput">
        </div>
        <div class="help-box top-10 bottom-10 rad-4"></div>
        <button type="submit" class="zButton primary">
            <span>{zThis z="Create"}</span>
        </button>
    </form>
</div>
{/if}
{/block}
