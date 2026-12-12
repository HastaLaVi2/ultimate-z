{*
    a product page (Layouts > Products): its features, the price and the order button.
    the pictures and texts of the product are its holders (below, in block 1).
    for reservations (a "daterange" feature) the visitor picks the dates first.
*}
{assign var="ztFeatures" value=$zPage->zPageGetFeatures($zContent->language->id)}
{assign var="ztPrice" value=""}
{assign var="ztRange" value=false}
{assign var="ztFav" value=isset($zFavorites) && in_array($zPage->id, $zFavorites)}
<section class="zt-section">
    <div class="zt-product">
        <div class="zt-card zt-product-info">
            <dl class="zt-features">
                {foreach from=$ztFeatures item=feature}
                    {if $feature->type == "currency"}
                        {if $ztPrice == ""}{assign var="ztPrice" value=$feature->dataWithCurrency}{/if}
                    {elseif $feature->type == "daterange" || $feature->type == "date"}
                        {assign var="ztRange" value=true}
                    {elseif $feature->data !== null && $feature->data !== ""}
                        <div>
                            <dt>{$feature->name|escape}</dt>
                            <dd>
                                {if $feature->type == "option" && isset($feature->options[$feature->data - 1])}
                                    {$feature->options[$feature->data - 1]|escape}
                                {elseif is_array($feature->data)}
                                    {foreach from=$feature->data item=value name=values}{$value|escape}{if !$smarty.foreach.values.last}, {/if}{/foreach}
                                {else}
                                    {$feature->data|escape}
                                {/if}
                            </dd>
                        </div>
                    {/if}
                {foreachelse}
                    <p class="zt-muted">{zThis z="No details yet."}</p>
                {/foreach}
            </dl>
        </div>
        <aside class="zt-card zt-buy">
            {if $ztPrice}
                <span class="zt-muted">{zThis z="Price"}</span>
                <div class="zt-price">{if is_array($ztPrice)}{min($ztPrice)}{else}{$ztPrice}{/if}</div>
            {/if}
            {if $z->eCommerce == "enabled"}
                <form method="GET" action="{zPageUrl ID="26"}" class="zt-form">
                    <input type="hidden" name="id_page" value="{$zPage->id}">
                    {if $ztRange || $z->eCommerce_type == "reservation"}
                        <div class="zt-row">
                            <label class="zt-field"><span>{zThis z="Check-in"}</span><input class="zInput" type="date" name="dates[]" required></label>
                            <label class="zt-field"><span>{zThis z="Check-out"}</span><input class="zInput" type="date" name="dates[]" required></label>
                        </div>
                    {/if}
                    <button class="zButton primary block">{if $z->eCommerce_type == "reservation"}{zThis z="Make a reservation"}{else}{zThis z="Buy now"}{/if}</button>
                </form>
            {/if}
            <button type="button" class="zButton ghost block zt-heart-text{if $ztFav} zt-on{/if}" data-zt-favorite="{$zPage->id}" aria-pressed="{if $ztFav}true{else}false{/if}">
                <i class="fa-{if $ztFav}solid{else}regular{/if} fa-heart"></i> {zThis z="Favorite"}
            </button>
        </aside>
    </div>
</section>
