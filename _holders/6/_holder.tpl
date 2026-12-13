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
    Contact Form: visitors write a message; it is sent by e-mail to the administrator
    (Preferences > E-mail). partial 1: the title above the form.
*}
<section class="zh zh-contact zt-card">
    {if $_1}<h2 class="zh-contact-title">{$_1|escape|regex_replace:"/^(\\S+)/u":"<b>$1</b>"|raw}</h2>{/if}
    <form method="POST" action="{$zContent->base_uri}" class="zt-form" data-zt-form="json">
        <input type="hidden" name="form_type" value="contact-message">
        <input type="text" name="website" class="zh-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="zt-row">
            <label class="zt-field"><span>{zThis z="Name"}</span><input class="zInput" type="text" name="name" autocomplete="name" required></label>
            <label class="zt-field"><span>{zThis z="Email"}</span><input class="zInput" type="email" name="email" autocomplete="email" required></label>
        </div>
        <label class="zt-field"><span>{zThis z="Message"}</span><textarea class="zTextarea" name="message" rows="5" maxlength="5000" required></textarea></label>
        <div class="zt-message"></div>
        <button class="zButton primary">{zThis z="Send"}</button>
    </form>
</section>
