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

{*
    ultimate Z default theme.
    it speaks the language of the admin panel: the same font, colors, buttons and inputs (z.css),
    on light cards. change the look in assets/theme.css (:root variables at the top).

    every page of the site uses this file. the account pages (login, signup, forgot, account,
    payment, preview) are in the folders next to it and replace the "zThemeMain" block.
*}

{extends file="_main.tpl"}

{* the folder of this theme, for its css and js: works for the pages in sub folders too *}
{assign var="zThemeUrl" value="{$zContent->srcFull["_main"]}{$smarty.current_dir|regex_replace:'#^.*/(_templates/[^/]+)/?$#':'$1'}/"}

{block name="zHead" append}
    <link rel="stylesheet" href="{$zThemeUrl}assets/theme.css?v={$zVersion}">
    <script defer src="{$zThemeUrl}assets/theme.js?v={$zVersion}"></script>
    <meta name="theme-color" content="#f2f7ff">
{/block}

{block name="zBodyClasses"}zTheme{/block}

{block name="zTop" append}
    {include file="./partials/header.tpl"}
{/block}

{block name="zContent" append}
    <main class="zt-main">
        {block name="zThemeMain"}
            {include file="./partials/hero.tpl"}

            {if $zPage->is_product}
                {include file="./partials/product.tpl"}
            {/if}

            <div class="zt-blocks">
                {zBlock ID="1"}
            </div>

            {if isset($products) && $products && !isset($smarty.post.return_type)}
                <section class="zt-section">
                    <div class="zt-products">
                        {foreach from=$products item=product}
                            {include file="./product/product_small.tpl"}
                        {/foreach}
                    </div>
                </section>
            {/if}
        {/block}
    </main>
{/block}

{block name="zAfter" append}
    {include file="./partials/footer.tpl"}
{/block}
