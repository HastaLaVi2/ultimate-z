{* sign up as a member (_starters/front/signup) *}
{extends file="../_template.tpl"}

{block name="zThemeMain"}
<section class="zt-auth">
    <div class="zt-card zt-auth-card">
        <h1 class="zt-title"><b>{zThis z="Create"}</b> {zThis z="an account"}</h1>

        {if isset($success) && $success}
            <div class="zAlert success">{$success|escape}</div>
            <a class="zButton primary block" href="{zPageUrl ID="22"}">{zThis z="Log in"}</a>
        {else}
            {if isset($error) && $error}<div class="zAlert">{$error|escape}</div>{/if}

            <form method="POST" action="{$zContent->base_uri}" class="zt-form">
                <input type="hidden" name="form_type" value="user-create">
                <div class="zt-row">
                    <label class="zt-field"><span>{zThis z="Name"}</span>
                        <input class="zInput" type="text" name="name" value="{$smarty.post.name|default:''|escape}" autocomplete="given-name" required></label>
                    <label class="zt-field"><span>{zThis z="Surname"}</span>
                        <input class="zInput" type="text" name="surname" value="{$smarty.post.surname|default:''|escape}" autocomplete="family-name" required></label>
                </div>
                {if $z->login_type == "username"}
                    <label class="zt-field"><span>{zThis z="Username"}</span>
                        <input class="zInput" type="text" name="username" value="{$smarty.post.username|default:''|escape}" autocomplete="username" required></label>
                {/if}
                <label class="zt-field"><span>{zThis z="Email"}</span>
                    <input class="zInput" type="email" name="email" value="{$smarty.post.email|default:''|escape}" autocomplete="email" required></label>
                {if $z->eCommerce_national_id}
                    <label class="zt-field"><span>{zThis z="National ID"}</span>
                        <input class="zInput" type="text" name="national_id" inputmode="numeric" required></label>
                {/if}
                <div class="zt-row">
                    <label class="zt-field"><span>{zThis z="Password"}</span>
                        <input class="zInput" type="password" name="password" minlength="8" autocomplete="new-password" required></label>
                    <label class="zt-field"><span>{zThis z="Confirm Password"}</span>
                        <input class="zInput" type="password" name="confirm_password" minlength="8" autocomplete="new-password" required></label>
                </div>
                <button class="zButton primary block">{zThis z="Create an account"}</button>
            </form>
        {/if}

        <div class="zt-auth-links">
            <span class="zt-muted">{zThis z="Already a member?"}</span>
            <a href="{zPageUrl ID="22"}">{zThis z="Log in"}</a>
        </div>
    </div>
</section>
{/block}
