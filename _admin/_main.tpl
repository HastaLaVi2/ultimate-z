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

<!DOCTYPE html>
<html lang="{$zContent->language->iso_code}">
<head>
    <title>{block name="zTitle"}{$zPage->name} {literal}|{/literal} zAdmin{/block}</title>
    {include file="../_holders/head.tpl"}
</head>
{$splitLayout = false}
{foreach $zAppMenu as $app}{if in_array($zPage->id, $app.pages) && !empty($app.children)}{$splitLayout = true}{/if}{/foreach}
<body class="back7 z-admin-layout{if $splitLayout} z-admin-split{/if}">
    {include file="_partials/loading.tpl"}

    <div class="floatingTheSpace fixed index-11 height-100 widthAll">
        <div class="height-80 widthAll back7" zMob-1200="height-120"></div>
    </div>

    <div id="zTop">{block name="zTop"}{/block}</div>

    {include file="_partials/navigationAssets.tpl"}
    {include file="_partials/sidebar.tpl"}
    <div class="z-admin-content widthAll pad-32 padT-32 padL-332" zMob-1200="padL-22 pad-22 padT-35">
        {block name="zHeader"}
            {include file="_partials/pageHeader.tpl"}
        {/block}

        <div class="zFont-xl text4 index-20 fixed" zMob-1200="padT-40" id="zPageTitle">
            <h3 class="boldText top-0 bottom-0">{block name="zPageTitle"}{$zPage->name}{/block}</h3>
        </div>

        <div class="font0 padT-70" zMob-1200="padT-100" id="zContent">
            {block name="zContent"}
            {/block}
        </div>

        {include file="_partials/footer.tpl"}
    </div>

    <div id="zFooter">
        {include file="../_holders/footer.tpl"}
    </div>

    <div id="zBottom">
        {block name="zBottom"}
        {/block}
    </div>
</body>
</html>
