{*
    one product in a list (pages with "all products" on, search results, the list loaded while scrolling).
    $product is a page object, or an array when the list is "lightweight".
    picture: the first image placed on the product page. price: its first "currency" feature.
*}
{if is_array($product)}
    {assign var="ztProduct" value=$zPageTools->zPageGetOne($zContent->language->id, $product.id)}
{else}
    {assign var="ztProduct" value=$product}
{/if}
{assign var="ztCover" value=$ztProduct->zPageGetCoverImage($zContent->language->id)}
{assign var="ztPrice" value=""}
{assign var="ztChips" value=[]}
{foreach from=$ztProduct->zPageGetFeatures($zContent->language->id) item=feature}
    {if $feature->type == "currency" && $ztPrice == ""}
        {assign var="ztPrice" value=$feature->dataWithCurrency}
    {elseif $feature->type == "option" && $feature->data && isset($feature->options[$feature->data - 1]) && count($ztChips) < 3}
        {$ztChips[] = "{$feature->options[$feature->data - 1]}"}
    {elseif $feature->type == "number" && $feature->data && count($ztChips) < 3}
        {$ztChips[] = "{$feature->data} {$feature->name}"}
    {/if}
{/foreach}
{assign var="ztFav" value=isset($zFavorites) && in_array($ztProduct->id, $zFavorites)}

<article class="zt-card zt-product-card zt-tone-{$ztProduct->id % 5}">
    <a class="zt-product-link" href="{$zContent->srcFull["main"]}{$ztProduct->url|regex_replace:'/^\//':''}">
        <span class="zt-product-image">
            {if $ztCover}
                <img src="{$zContent->srcFull["media"]}/{$ztCover}" alt="" loading="lazy">
            {else}
                <span class="zt-product-mark">{$ztProduct->name|regex_replace:'/^\s*(\S).*$/u':'$1'|upper|escape}</span>
            {/if}
        </span>
        <span class="zt-product-body">
            <span class="zt-product-name">{$ztProduct->name|escape}</span>
            {if $ztChips}
                <span class="zt-chips">{foreach from=$ztChips item=chip}<span class="zt-chip">{$chip|escape}</span>{/foreach}</span>
            {/if}
            <span class="zt-product-foot">
                <b class="zt-product-price">{if $ztPrice}{if is_array($ztPrice)}{min($ztPrice)}{else}{$ztPrice}{/if}{/if}</b>
                <span class="zt-product-more">{zThis z="See more"} <i class="fas fa-arrow-right"></i></span>
            </span>
        </span>
    </a>
    <button type="button" class="zt-heart{if $ztFav} zt-on{/if}" data-zt-favorite="{$ztProduct->id}" aria-pressed="{if $ztFav}true{else}false{/if}" aria-label="{zThis z="Favorite"}">
        <i class="fa-{if $ztFav}solid{else}regular{/if} fa-heart"></i>
    </button>
</article>
