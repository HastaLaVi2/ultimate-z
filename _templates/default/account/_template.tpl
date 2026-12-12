{*
    the account of a member (_starters/front/account): orders, profile, password, addresses.
    the forms are sent in the background; the answer is "Change has been made." or an error text
    (assets/theme.js, data-zt-form="text").
*}
{extends file="../_template.tpl"}

{block name="zThemeMain"}
{assign var="ztDone" value={zThis z="Change has been made."}}
<section class="zt-account">
    <aside class="zt-card zt-profile">
        <div class="zt-avatar">{$zUser->name|regex_replace:'/^\s*(\S).*$/u':'$1'|upper|escape}{$zUser->surname|regex_replace:'/^\s*(\S).*$/u':'$1'|upper|escape}</div>
        <b class="zt-profile-name">{$zUser->name|escape} {$zUser->surname|escape}</b>
        <span class="zt-muted">{$zUser->email|escape}</span>
        <nav class="zt-side-nav">
            <a href="#orders"><i class="fas fa-receipt"></i> {zThis z="My Orders"}</a>
            <a href="#profile"><i class="far fa-user"></i> {zThis z="Profile"}</a>
            <a href="#password"><i class="fas fa-key"></i> {zThis z="Password"}</a>
            <a href="#addresses"><i class="fas fa-location-dot"></i> {zThis z="Addresses"}</a>
        </nav>
        <a class="zButton secondary block" href="{zPageUrl ID="28"}"><i class="fas fa-right-from-bracket"></i> {zThis z="Log out"}</a>
    </aside>

    <div class="zt-account-main">
        <h1 class="zt-title"><b>{zThis z="Hello"},</b> {$zUser->name|escape}</h1>

        <section class="zt-card" id="orders">
            <h2 class="zt-card-title">{zThis z="My Orders"}</h2>
            {assign var="ztOrders" value=$zUser->zUserGetOrders($zContent->language->id)}
            {if $ztOrders}
                <div class="zt-list">
                    {foreach from=$ztOrders item=order}
                        <a class="zt-list-item" href="{zPageUrl ID="34"}?id_order={$order->id}">
                            <span class="zt-list-mark">#{$order->id}</span>
                            <span class="zt-list-text"><b>{zPageName ID=$order->id_page}</b><small>{$order->date}</small></span>
                            <span class="zt-list-end">{$order->price1} {if $order->currency}{$order->currency->icon}{/if}</span>
                        </a>
                    {/foreach}
                </div>
            {else}
                <p class="zt-muted">{zThis z="You have no orders yet."}</p>
            {/if}
        </section>

        <section class="zt-card" id="profile">
            <h2 class="zt-card-title">{zThis z="Profile"}</h2>
            <form method="POST" action="{$zContent->base_uri}" class="zt-form" data-zt-form="text" data-zt-done="{$ztDone|escape}">
                <input type="hidden" name="form_type" value="change-name">
                <div class="zt-row">
                    <label class="zt-field"><span>{zThis z="Name"}</span><input class="zInput" type="text" name="name_new" value="{$zUser->name|escape}" required></label>
                    <label class="zt-field"><span>{zThis z="Surname"}</span><input class="zInput" type="text" name="surname_new" value="{$zUser->surname|escape}" required></label>
                </div>
                <div class="zt-message"></div>
                <button class="zButton primary">{zThis z="Save"}</button>
            </form>
            <form method="POST" action="{$zContent->base_uri}" class="zt-form zt-top" data-zt-form="text" data-zt-done="{$ztDone|escape}">
                <input type="hidden" name="form_type" value="change-email">
                <label class="zt-field"><span>{zThis z="Email"}</span><input class="zInput" type="email" name="email_new" value="{$zUser->email|escape}" required></label>
                <div class="zt-message"></div>
                <button class="zButton primary">{zThis z="Save"}</button>
            </form>
        </section>

        <section class="zt-card" id="password">
            <h2 class="zt-card-title">{zThis z="Password"}</h2>
            <form method="POST" action="{$zContent->base_uri}" class="zt-form" data-zt-form="text" data-zt-done="{$ztDone|escape}">
                <input type="hidden" name="form_type" value="change-password">
                <label class="zt-field"><span>{zThis z="Old Password"}</span><input class="zInput" type="password" name="password" autocomplete="current-password" required></label>
                <div class="zt-row">
                    <label class="zt-field"><span>{zThis z="New Password"}</span><input class="zInput" type="password" name="password_new" minlength="8" autocomplete="new-password" required></label>
                    <label class="zt-field"><span>{zThis z="Confirm Password"}</span><input class="zInput" type="password" name="confirm_password" minlength="8" autocomplete="new-password" required data-zt-same="password_new"></label>
                </div>
                <div class="zt-message"></div>
                <button class="zButton primary">{zThis z="Change my password"}</button>
            </form>
        </section>

        <section class="zt-card" id="addresses">
            <h2 class="zt-card-title">{zThis z="Addresses"}</h2>
            {assign var="ztAddresses" value=$zUser->zUserGetAddresses()}
            {if $ztAddresses}
                <div class="zt-list">
                    {foreach from=$ztAddresses item=address}
                        <div class="zt-list-item">
                            <span class="zt-list-mark"><i class="fas fa-location-dot"></i></span>
                            <span class="zt-list-text"><b>{$address->name|escape}</b><small>{$address->line_1|escape} {$address->line_2|escape}, {$address->zip_code|escape} {$address->city|escape} / {$address->country|escape} · {$address->phone|escape}</small></span>
                            <form method="POST" action="{$zContent->base_uri}" data-zt-form="text" data-zt-done="{$ztDone|escape}" data-zt-reload="1">
                                <input type="hidden" name="form_type" value="delete-address">
                                <input type="hidden" name="id_address" value="{$address->id}">
                                <button class="zButton small secondary danger">{zThis z="Delete"}</button>
                            </form>
                        </div>
                    {/foreach}
                </div>
            {else}
                <p class="zt-muted">{zThis z="You have no saved addresses."}</p>
            {/if}

            <h3 class="zt-subtitle">{zThis z="New Address"}</h3>
            <form method="POST" action="{$zContent->base_uri}" class="zt-form" data-zt-form="text" data-zt-done="{$ztDone|escape}" data-zt-reload="1">
                <input type="hidden" name="form_type" value="new-address">
                {include file="../partials/address-fields.tpl"}
                <div class="zt-message"></div>
                <button class="zButton primary">{zThis z="Save"}</button>
            </form>
        </section>
    </div>
</section>
{/block}
