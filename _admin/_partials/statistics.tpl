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

<div class="col-4 colTop padLR-20 zMob-padB-20 zFont-xl">
    <div class="whiteBack rad-big pad-20 padL-2_3em">
        <i class="fas fa-eye floatingSpace top-1em pad-13 whiteText rad-mid left--10" style="background: #9694ff"></i>
        <h6 class="text6 weight-600 top-0 bottom-10">{zThis z="Total Page Views"}</h6>
        <h6 class="top-0 bottom-0">{number_format($zTools->zToolsViewsTotal(), $z->cur_decimals, $z->cur_decimal_point, $z->cur_thousands_separator)}</h6>
    </div>
</div>
<div class="col-4 colTop padLR-10 zMob-padB-20 zFont-xl">
    <div class="whiteBack rad-big pad-20 padL-2_3em">
        <i class="fas fa-user floatingSpace top-1em pad-13 whiteText rad-mid left--10" style="background: #57caeb"></i>
        <h6 class="text6 weight-600 top-0 bottom-10">{zThis z="Total Users"}</h6>
        <h6 class="top-0 bottom-0">{number_format($zTools->zToolsUsersTotal(), $z->cur_decimals, $z->cur_decimal_point, $z->cur_thousands_separator)}</h6>
    </div>
</div>
<div class="col-4 colTop padL-20 zMob-padB-20 zFont-xl">
    <div class="whiteBack rad-big pad-20 padL-2_3em">
        <i class="fas fa-bookmark floatingSpace top-1em pad-13 whiteText rad-mid left--10" style="background: #ff7976"></i>
        <h6 class="text6 weight-600 top-0 bottom-10">{zThis z="Total Pages"}</h6>
        <h6 class="top-0 bottom-0">{number_format($zTools->zToolsPagesTotal(), $z->cur_decimals, $z->cur_decimal_point, $z->cur_thousands_separator)}</h6>
    </div>
</div>
