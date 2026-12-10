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

{if isset($_mButton)}
    <a href="#modal{if isset($_mLabel)}{$_mLabel}{/if}" class="zButton zHov-zShadow5 primary sweet font-16">{$_mButton}</a>
{/if}

<div class="zModal" id="modal{if isset($_mLabel)}{$_mLabel}{/if}">
    <div class="zCancel" href="#"></div>
    <div class="zModalContent rad-big" zMob-768="zCol-11">
        <div class="pad-20">
            {if isset($_mForm)}
                <form {if isset($_mFormId)}id="{$_mFormId}" {/if} class="zForm" method="POST" role="form"
                    action="{$_mForm}">
                {/if}
                <div class="modal-header bg-primary">
                    <h5 class="top-0 bottom-0 font-18">
                        {if isset($_mTitle)}{$_mTitle}{/if}
                    </h5>
                </div>
                <div class="zInside gray2 font-15 padTB-20">
                    <div class="displayNone">{if isset($_mHidden)}{$_mHidden}{/if}</div>
                    {if isset($_mContent)}{$_mContent}{/if}
                </div>
                <div class="rightText">
                    {if !isset($_noClose)}
                        <span class="zButton pointThis boldText backTrans boldMin-0 sweet font-16" href="#">
                            {zThis z="Close"}
                        </span>
                    {/if}
                    {if isset($_mForm)}
                        <button type="submit" class="zButton zHov-zShadow5 primary sweet font-16">
                            <span>{if isset($_mSubmit)}{$_mSubmit}{else}{zThis z="Accept"}{/if}</span>
                        </button>
                    {/if}
                </div>
                {if isset($_mForm)}
                </form>
            {/if}
        </div>
    </div>
</div>
<script>
$("#modal{if isset($_mLabel)}{$_mLabel}{/if} .backTrans, #modal{if isset($_mLabel)}{$_mLabel}{/if} .zCancel").on("click", function(event) {
    var scroll = document.documentElement.scrollTop;
    window.location.replace("#");
    window.scrollTo({
        top: scroll,
        left: 0,
        behavior: "instant",
    });
});
</script>