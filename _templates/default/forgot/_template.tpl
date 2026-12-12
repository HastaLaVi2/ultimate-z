{*
    forgot password (_starters/front/forgot):
    without a valid link it asks for the e-mail; with the link from the e-mail it asks for the new password.
    the answers come back as "1~message~SUCCESS|ERROR" (see assets/theme.js, data-zt-form="tilde").
*}
{extends file="../_template.tpl"}

{block name="zThemeMain"}
<section class="zt-auth">
    <div class="zt-card zt-auth-card">
        {if isset($changeToken) && $changeToken}
            <h1 class="zt-title"><b>{zThis z="New"}</b> {zThis z="password"}</h1>
            <form method="POST" action="{$zContent->base_uri}" class="zt-form" data-zt-form="tilde">
                <input type="hidden" name="email" value="{$smarty.get.email|escape}">
                <input type="hidden" name="token" value="{$smarty.get.token|escape}">
                <input type="hidden" name="langcode" value="{$zContent->language->id}">
                <label class="zt-field"><span>{zThis z="Password"}</span>
                    <input class="zInput" type="password" name="password" minlength="8" autocomplete="new-password" required></label>
                <label class="zt-field"><span>{zThis z="Confirm Password"}</span>
                    <input class="zInput" type="password" name="confirm_password" minlength="8" autocomplete="new-password" required data-zt-same="password"></label>
                <div class="zt-message"></div>
                <button class="zButton primary block">{zThis z="Change my password"}</button>
            </form>
        {else}
            <h1 class="zt-title"><b>{zThis z="Forgot"}</b> {zThis z="your password?"}</h1>
            <p class="zt-muted">{zThis z="Write your e-mail address. We send you a link to choose a new password."}</p>
            {if isset($smarty.get.token)}<div class="zAlert">{zThis z="This link is not valid or has expired."}</div>{/if}
            <form method="POST" action="{$zContent->base_uri}" class="zt-form" data-zt-form="tilde">
                <input type="hidden" name="langcode" value="{$zContent->language->id}">
                <label class="zt-field"><span>{zThis z="Email"}</span>
                    <input class="zInput" type="email" name="email" autocomplete="email" required></label>
                <div class="zt-message"></div>
                <button class="zButton primary block">{zThis z="Send the link"}</button>
            </form>
        {/if}
        <div class="zt-auth-links">
            <a href="{zPageUrl ID="22"}">{zThis z="Log in"}</a>
        </div>
    </div>
</section>
{/block}
