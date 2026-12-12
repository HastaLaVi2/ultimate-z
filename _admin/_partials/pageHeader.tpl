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

<header class="floatingTheSpace fixed displayNone zMob1200-no index-50">
    <div class="pointThis text5 button-sidebar inLine top--5">
        <i class="fas fa-bars font-25"></i>
    </div>
</header>
<nav class="floatingTheRight top-30 right-30 fixed index-50">
    <a href="{$zContent->srcFull["_main"]}" target="_blank" class="inLine colTop pointThis right-30 rightText index-10">
        <div class="no zMob768-displayNone" id="siteNameLeft">
            <div class="inLine verMid zFont-sm">
                {zThis z="View"}
                <div class="zFont-xs">{$z->name}</div>
            </div>
            <div class="inLine verMid">
                <i class="fas fa-home padL-10 font-1_2em"></i>
            </div>
        </div>
    </a>
    {if !empty($zNotificationsEnabled)}
    <a href="{$zContent->srcFull['_main']}_admin/notifications/" class="z-notification-bell" aria-label="{zThis z='Notifications'}"><i class="fas fa-bell" aria-hidden="true"></i><span data-z-unread hidden>0</span></a>
    {/if}
    <div id="zUser" class="inLine colTop pointThis zTog-userMenu index-10">
        <div class="inLine colTop rightText padR-15">
            <h5 class="top-0 bottom-0">{$zUser->nameSurname}</h5>
            <h6 class="top-0 bottom-0">{$zUser->rank_name}</h6>
        </div>
        <div class="inLine width-39">
            <img src="{$zContent->srcFull["images"]}/user/profile/{$zUser->id_picture}.jpg" class="pagePic widthAll rad-half">
        </div>
    </div>
    <div class="zShow-userMenu displayNone">
        <div class="floatingTheRight whiteBack rad-big pad-20 index-10 width-250 zShadow zFont-md">
            <div class="zFont-sm weight-700 gray3 bottom-10">{zThis z="Hello"}, {$zUser->name}!</div>
            <a href="{$zContent->srcFull["_main"]}" target="_blank" class="displayNone zMob768-no">
                <div id="siteNameRight" class="left--20 right--20 padTB-10 padLR-20 zHov-grayBack1 animSlow gray3 boldSoG1 boldNoL boldNoR boldNoT boldMin-1">
                    <div class="inLine verMid">
                        <i class="fas fa-home padR-10"></i>
                    </div>
                    <div class="inLine verMid zFont-sm">
                        {zThis z="View"}
                        <div class="zFont-xs">{$z->name}</div>
                    </div>
                </div>
            </a>
            {if $zUser->id_rank == "1" || $zUser->id_rank == "2"}
            <a href="{$zContent->srcFull["_main"]}_admin/profile/">
                <div class="left--20 right--20 padTB-10 padLR-20 zHov-grayBack1 animSlow gray3">
                    <i class="fas fa-id-badge padR-10"></i>
                    {$zPageTools->zPageGetPageName("11", $zUser->id_lang)}
                </div>
            </a>
            {/if}
            <a id="zLogout" href="{$zContent->srcFull["_main"]}_admin/logout/" class="forceLink">
                <div class="left--20 right--20 bottom--20 rad-b-big padTB-10 padLR-20 zHov-grayBack1 animSlow gray3 boldSoG1 boldNoL boldNoR boldNoB boldMin-1">
                    <i class="fas fa-sign-out-alt padR-10"></i>
                    {zThis z="Log out"}
                </div>
            </a>
        </div>
    </div>
</nav>
