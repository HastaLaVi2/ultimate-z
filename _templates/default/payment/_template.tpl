{*
    checkout (_starters/front/payment): ?id_page=<product>[&dates[]=…&dates[]=…]
      - members choose one of their addresses (or add one on the account page),
      - visitors create an account or continue without one,
      - option features of the product are chosen here, the payment method too.
    the answer is "Change has been made." or "ERROR…" (assets/theme.js, data-zt-form="text").
    after a bank payment the bank sends the visitor back with ?form_type=payment_response.
*}
{extends file="../_template.tpl"}

{block name="zThemeMain"}
{assign var="ztDone" value={zThis z="Change has been made."}}
<section class="zt-section">
    {if isset($payment_response)}
        <div class="zt-card zt-result">
            {if isset($payment_response.error_message) && $payment_response.error_message}
                <h1 class="zt-title"><b>{zThis z="Payment"}</b> {zThis z="failed"}</h1>
                <div class="zAlert">{$payment_response.error_message|escape}</div>
            {else}
                <h1 class="zt-title"><b>{zThis z="Thank you!"}</b></h1>
                <p>{zThis z="Your payment has been received."}</p>
            {/if}
            <a class="zButton primary" href="{zPageUrl ID="27"}">{zThis z="My Orders"}</a>
        </div>
    {elseif !isset($zProduct) || !$zProduct || !$zProduct->is_product}
        <div class="zt-card zt-result">
            <h1 class="zt-title"><b>{zThis z="Checkout"}</b></h1>
            <p class="zt-muted">{zThis z="Choose a product first."}</p>
        </div>
    {else}
        {assign var="ztLogged" value=isset($zUser) && $zUser}
        {assign var="ztFeatures" value=$zProduct->zPageGetFeatures($zContent->language->id)}
        {assign var="ztCurrency" value=""}
        {assign var="ztPrice" value=""}
        {foreach from=$ztFeatures item=feature}
            {if $feature->type == "currency" && $ztPrice == ""}
                {assign var="ztPrice" value=$feature->dataWithCurrency}
                {assign var="ztCurrency" value=$feature->currency}
            {/if}
        {/foreach}
        {assign var="ztCover" value=$zProduct->zPageGetCoverImage($zContent->language->id)}

        <form method="POST" action="{$zContent->base_uri}" class="zt-checkout" data-zt-form="text" data-zt-done="{$ztDone|escape}" data-zt-success="#zt-ordered">
            <input type="hidden" name="id_page" value="{$zProduct->id}">
            <input type="hidden" name="id_status" value="1">
            {if $ztCurrency}<input type="hidden" name="currency" value="{$ztCurrency->name|escape}">{/if}
            {if isset($smarty.get.dates) && is_array($smarty.get.dates)}
                {foreach from=$smarty.get.dates item=date}<input type="hidden" name="dates[]" value="{$date|escape}">{/foreach}
            {/if}

            <div class="zt-checkout-main">
                <h1 class="zt-title"><b>{zThis z="Complete"}</b> {zThis z="your order"}</h1>

                <section class="zt-card">
                    <h2 class="zt-card-title">{zThis z="Your Details"}</h2>
                    {if $ztLogged}
                        <input type="hidden" name="id_user" value="{$zUser->id}">
                        <p><b>{$zUser->name|escape} {$zUser->surname|escape}</b> <span class="zt-muted">· {$zUser->email|escape}</span></p>
                        {assign var="ztAddresses" value=$zUser->zUserGetAddresses()}
                        {if $ztAddresses}
                            <div class="zt-choices">
                                {foreach from=$ztAddresses item=address name=addr}
                                    <label class="zt-choice">
                                        <input type="radio" class="zRadio" name="id_address[]" value="{$address->id}" {if $smarty.foreach.addr.first}checked{/if} required>
                                        <span><b>{$address->name|escape}</b><small>{$address->line_1|escape}, {$address->zip_code|escape} {$address->city|escape} / {$address->country|escape}</small></span>
                                    </label>
                                {/foreach}
                            </div>
                        {else}
                            <div class="zAlert">{zThis z="Add an address on your account page first."}</div>
                            <a class="zButton secondary" href="{zPageUrl ID="27"}#addresses">{zThis z="My Account"}</a>
                        {/if}
                    {else}
                        <div class="zt-tabs" role="tablist">
                            <a class="zButton secondary" href="{zPageUrl ID="22"}">{zThis z="Log in"}</a>
                            <span class="zt-muted">{zThis z="or continue as a new customer:"}</span>
                        </div>
                        <input type="hidden" name="form_type" value="user-create">
                        <div class="zt-row">
                            <label class="zt-field"><span>{zThis z="Name"}</span><input class="zInput" type="text" name="name" autocomplete="given-name" required></label>
                            <label class="zt-field"><span>{zThis z="Surname"}</span><input class="zInput" type="text" name="surname" autocomplete="family-name" required></label>
                        </div>
                        {if $z->login_type == "username"}
                            <label class="zt-field"><span>{zThis z="Username"}</span><input class="zInput" type="text" name="username" autocomplete="username" required></label>
                        {/if}
                        <label class="zt-field"><span>{zThis z="Email"}</span><input class="zInput" type="email" name="email" autocomplete="email" required></label>
                        {if $z->eCommerce_national_id}
                            <label class="zt-field"><span>{zThis z="National ID"}</span><input class="zInput" type="text" name="national_id" inputmode="numeric" required></label>
                        {/if}
                        <div class="zt-row">
                            <label class="zt-field"><span>{zThis z="Password"}</span><input class="zInput" type="password" name="password" minlength="8" autocomplete="new-password" required></label>
                            <label class="zt-field"><span>{zThis z="Confirm Password"}</span><input class="zInput" type="password" name="confirm_password" minlength="8" autocomplete="new-password" required data-zt-same="password"></label>
                        </div>
                        <h3 class="zt-subtitle">{zThis z="Address"}</h3>
                        {include file="../partials/address-fields.tpl"}
                    {/if}
                </section>

                {assign var="ztOptions" value=false}
                {foreach from=$ztFeatures item=feature}{if $feature->type == "option" && $feature->options}{assign var="ztOptions" value=true}{/if}{/foreach}
                {if $ztOptions}
                    <section class="zt-card">
                        <h2 class="zt-card-title">{zThis z="Options"}</h2>
                        {foreach from=$ztFeatures item=feature}
                            {if $feature->type == "option" && $feature->options}
                                <label class="zt-field"><span>{$feature->name|escape}</span>
                                    <select class="zSelect" name="features[{$feature->id}]">
                                        {foreach from=$feature->options key=k item=option}
                                            {if $option !== ""}<option value="{$k+1}">{$option|escape}</option>{/if}
                                        {/foreach}
                                    </select>
                                </label>
                            {/if}
                        {/foreach}
                    </section>
                {/if}

                <section class="zt-card">
                    <h2 class="zt-card-title">{zThis z="Payment Method"}</h2>
                    <div class="zt-choices">
                        {foreach from=$zTools->zToolsGetAllPaymentMethods($zContent->language->id) item=method name=pay}
                            <label class="zt-choice">
                                <input type="radio" class="zRadio" name="id_payment_method[]" value="{$method->id}" {if $smarty.foreach.pay.first}checked{/if} required>
                                <span><b>{$method->name|escape}</b></span>
                            </label>
                        {foreachelse}
                            <p class="zt-muted">{zThis z="No payment method is active."}</p>
                        {/foreach}
                    </div>
                </section>
            </div>

            <aside class="zt-card zt-summary">
                <h2 class="zt-card-title">{zThis z="Order Summary"}</h2>
                {if $ztCover}<img class="zt-summary-image" src="{$zContent->srcFull["media"]}/{$ztCover}" alt="">{/if}
                <b class="zt-summary-name">{$zProduct->name|escape}</b>
                {if isset($smarty.get.dates) && is_array($smarty.get.dates) && count($smarty.get.dates) == 2}
                    <p class="zt-muted"><i class="far fa-calendar"></i> {$smarty.get.dates[0]|escape} → {$smarty.get.dates[1]|escape}</p>
                {/if}
                {if $ztPrice}
                    <div class="zt-summary-total"><span>{zThis z="Total"}</span><b>{if is_array($ztPrice)}{$ztPrice[0]}{else}{$ztPrice}{/if}</b></div>
                {/if}
                <div class="zt-message"></div>
                <button class="zButton primary block" {if $ztLogged && !$zUser->zUserGetAddresses()}disabled{/if}>{zThis z="Place the order"}</button>
            </aside>
        </form>

        <div class="zt-card zt-result" id="zt-ordered" hidden>
            <h1 class="zt-title"><b>{zThis z="Thank you!"}</b></h1>
            <p>{zThis z="Your order has been made."}</p>
            <a class="zButton primary" href="{zPageUrl ID="27"}#orders">{zThis z="My Orders"}</a>
        </div>
    {/if}
</section>
{/block}
