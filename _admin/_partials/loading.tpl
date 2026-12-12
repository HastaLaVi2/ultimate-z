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

<style>
.z-page-loader { position:fixed; top:0; bottom:0; left:var(--z-loader-left, 0px); right:0; width:auto; height:100%; }
#zLoad1 { z-index:1000; }
#zLoad2 { z-index:1001; }
#zLoad0_1 { left:0; z-index:10000; }
#zLoad0_2 { left:0; z-index:10001; }
.z-loader-center { position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); text-align:center; }
.z-loader-symbol { display:grid; place-items:center; width:90px; height:90px; margin:auto; }
.z-loader-symbol > div { grid-area:1 / 1; }
</style>
<div id="zLoad1" zEffect="fade" class="z-page-loader displayNone mortalW-8 index-12"></div>
<div id="zLoad2" zEffect="fade" class="z-page-loader displayNone back7 zFont-xl index-13" role="status" aria-label="{zThis z='Loading...'}">
    <div class="z-loader-center">
        <div class="z-loader-symbol" aria-hidden="true">
            <div class="clockInfinite back6 square-90 rad-20 pad-3"><div class="back7 widthAll row-12 rad-17"></div></div>
            <div class="xclockInfinite back2 square-90 rad-20 pad-3"><div class="back7 widthAll row-12 rad-17"></div></div>
        </div>
    </div>
</div>
<div id="zLoad0_1" zEffect="fade" class="zPreLoadOut z-page-loader"></div>
<div id="zLoad0_2" zEffect="fade" class="zPreLoadIn back7 z-page-loader" role="status" aria-label="{zThis z='Loading...'}">
    <div class="z-loader-center">
        <div class="z-loader-symbol" aria-hidden="true">
            <div class="clockInfinite back6 square-90 rad-20 pad-3"><div class="back7 widthAll row-12 rad-17"></div></div>
            <div class="xclockInfinite back2 square-90 rad-20 pad-3"><div class="back7 widthAll row-12 rad-17"></div></div>
        </div>
        <div class="padT-20 text1">{if $zAdmin}ultimate Z{else}{$z->name}{/if}</div>
    </div>
</div>
