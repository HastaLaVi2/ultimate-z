{* log in for members (_starters/front/login): the fields follow Preferences > login type *}
{extends file="../_template.tpl"}

{block name="zThemeMain"}
<section class="zt-auth">
    <div class="zt-card zt-auth-card">
        <h1 class="zt-title"><b>{zThis z="Log in"}</b></h1>
        <p class="zt-muted">{zThis z="Welcome back. Log in to see your orders and your account."}</p>

        {if isset($error) && $error}<div class="zAlert">{$error|escape}</div>{/if}

        <form method="POST" action="{$zContent->base_uri}" class="zt-form">
            {if $z->login_type == "username"}
                <label class="zt-field"><span>{zThis z="Username"}</span>
                    <input class="zInput" type="text" name="username" autocomplete="username" required></label>
            {else}
                <div class="zt-row">
                    <label class="zt-field"><span>{zThis z="Name"}</span>
                        <input class="zInput" type="text" name="name" autocomplete="given-name" required></label>
                    <label class="zt-field"><span>{zThis z="Surname"}</span>
                        <input class="zInput" type="text" name="surname" autocomplete="family-name" required></label>
                </div>
            {/if}
            <label class="zt-field"><span>{zThis z="Password"}</span>
                <input class="zInput" type="password" name="password" autocomplete="current-password" required></label>
            <label class="zt-check"><input type="checkbox" class="zCheckbox" name="keepLoggedIn" value="1"> {zThis z="Keep me logged in"}</label>
            <input type="hidden" name="langcode" value="{$zContent->language->id}">
            <button class="zButton primary block">{zThis z="Log in"}</button>
        </form>

        <div class="zt-auth-links">
            <a href="{zPageUrl ID="29"}">{zThis z="Forgot your password?"}</a>
            <a href="{zPageUrl ID="21"}">{zThis z="Create an account"}</a>
        </div>
    </div>
</section>
{/block}
