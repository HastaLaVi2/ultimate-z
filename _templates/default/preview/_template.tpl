{* order summary: ?id_order=<id>, only for the member who made the order *}
{extends file="../_template.tpl"}

{block name="zThemeMain"}
<section class="zt-section">
    {assign var="ztOrder" value=null}
    {if isset($smarty.get.id_order) && isset($zUser) && $zUser}
        {foreach from=$zUser->zUserGetOrders($zContent->language->id) item=order}
            {if $order->id == $smarty.get.id_order}{assign var="ztOrder" value=$order}{/if}
        {/foreach}
    {/if}

    {if $ztOrder}
        <div class="zt-card zt-result">
            <h1 class="zt-title"><b>{zThis z="Order"}</b> #{$ztOrder->id}</h1>
            <dl class="zt-features">
                <div><dt>{zThis z="Product"}</dt><dd>{zPageName ID=$ztOrder->id_page}</dd></div>
                <div><dt>{zThis z="Date"}</dt><dd>{$ztOrder->date}</dd></div>
                {if $ztOrder->dates && is_array($ztOrder->dates) && count($ztOrder->dates) == 2}
                    <div><dt>{zThis z="Dates"}</dt><dd>{$ztOrder->dates[0]} → {$ztOrder->dates[1]}</dd></div>
                {/if}
                <div><dt>{zThis z="Total"}</dt><dd><b>{$ztOrder->price1} {if $ztOrder->currency}{$ztOrder->currency->icon}{/if}</b></dd></div>
            </dl>
            <a class="zButton secondary" href="{zPageUrl ID="27"}#orders">{zThis z="My Orders"}</a>
        </div>
    {else}
        <div class="zt-card zt-result">
            <h1 class="zt-title"><b>{zThis z="Order"}</b> {zThis z="not found"}</h1>
            <p class="zt-muted">{zThis z="Log in to see your orders."}</p>
            <a class="zButton primary" href="{zPageUrl ID="27"}">{zThis z="My Account"}</a>
        </div>
    {/if}
</section>
{/block}
