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

{extends file="_main.tpl"}

{block name="zContent" append}
    <div class="col-3 colTop padR-10 zMob-padB-20">
        {include file="dashboard/admin/_partials/user_card.tpl"}
        <div class="widthAll zMob-padB-20 padT-20">
            {if $z->eCommerce == "enabled"}
                <div class="whiteBack rad-big pad-0 zFont-md bottom-20">
                    <h4 class="zFont-lg top-0 bottom-0 text4 boldText pad-20">{zThis z="Total Orders by Day"}</h4>
                    <div class="widthAll padL-20 padR-100">
                        {zThis z="Total Orders"}
                        <span class="floatingTheRight rightText padR-20 boldText" style="color:#5350e9">
                            {number_format($zOrderTools->zOrderGetAllNumber(), $z->cur_decimals, $z->cur_decimal_point, $z->cur_thousands_separator)}<br>
                            ({$zOrderTools->zOrderGetAllPrices()})
                        </span>
                    </div>
                    <div id="chart-totalOrders" class="left--22 right--10"></div>
                </div>
            {/if}
            <div class="whiteBack rad-big pad-0 zFont-md">
                <h4 class="zFont-lg top-0 bottom-0 text4 boldText pad-20 index-3">{zThis z="Views by Pages"}</h4>
                {if isset($smarty.get.page_count)}{$start = $smarty.get.page_count}{else}{$start = 6}{/if}
                {assign var=allPages value=$zPageTools->zPageGetAll($zContent->language->id, "front", null, null, null, null, [$start, 3])}
                {assign var=allPagesCount value=$zPageTools->zPageGetAll($zContent->language->id, "front", null, null, null, null, null, [], true)}
                {$pageStats = []}
                {foreach from=$allPages item=page}
                    {if $page->id > 1000}
                        {$pageStats[] = $page}
                    {/if}
                {/foreach}
                <input type="hidden" id="startTabs" value="{$start}">
                <div id="statsTabs">
                    {foreach from=$pageStats key=key item=page}
                        <div id="chartParent-{$page->id}" color="{if ($key+1) % 3 == 0}#dc3545{elseif ($key+1) % 2 == 0}#008b75{else}#5350e9{/if}">
                            <div class="widthAll padL-20 padR-100">
                                {$page->name}
                                <span class="floatingTheRight padR-20 boldText" style="color: {if ($key+1) % 3 == 0}#dc3545{elseif ($key+1) % 2 == 0}#008b75{else}#5350e9{/if}">
                                    {number_format($page->zPageGetViews(), $z->cur_decimals, $z->cur_decimal_point, $z->cur_thousands_separator)}
                                </span>
                            </div>
                            <div id="chart-{$page->id}" class="left--22 right--10"></div>
                        </div>
                    {/foreach}
                </div>
                <div id="statsTabsNav" class="widthAll centerText pad-20 bottom-20 index-3">
                    <div class="zDatePrev zCol-6 padR-5 {if $start == 6}gray2{else}pointThis text4{/if}">
                        <div class="{if $start == 6}grayBack1{else}back7{/if} rad-small">
                            <i class="fas fa-chevron-left"></i>
                        </div>
                    </div>
                    <div class="zDateNext zCol-6 padL-5 {if $allPagesCount[1] > 3 && !((intval($start) + 3) > $allPagesCount[1])}pointThis text4{else}gray2{/if}">
                        <div class="{if $allPagesCount[1] > 3 && !((intval($start) + 3) > $allPagesCount[1])}back7{else}grayBack1{/if} rad-small">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-9 colTop">
        {include file="dashboard/admin/_partials/statistics.tpl"}
        <div class="widthAll padL-20 zMob-padB-20 padT-20 zMob-padT-0">
            {if $z->eCommerce == "enabled"}
            <div class="whiteBack rad-big pad-10 zFont-md bottom-20">
                <h4 class="zFont-lg top-0 text4 boldText padLR-10 padT-10">{zThis z="Latest Orders"}</h4>
                <a class="right-20 top-20 floatingTheRight" href="{zPageUrl ID=25}">
                    <h4 class="zFont-lg top-0 bottom-0 text4 boldText">
                        {zThis z="See All"} <i class="fas fa-chevron-right"></i>
                    </h4>
                </a>
                <div>
                {foreach from=$zOrderTools->zOrderGetAll($zContent->language->id, null, [0, 3], true) item=order key=key}
                    <div class="zCol-4 padLR-10 padB-10" zMob-1000="zCol-12">
                        <a href="{zPageUrl ID=30}/?id_order={$order->id}">
                            <div class="back7 rad-mid pad-10 zFont-sm">
                                <div class="boldText text5">{$order->zOrderGetUser()->nameSurname}</div>
                                <div class="weight-400 gray3">{$order->date}</div>
                                <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR top-5 bottom-5"></div>
                                <div class="boldText text5">{$order->currency->icon} {$order->price1}</div>
                            </div>
                        </a>
                    </div>
                {/foreach}
                </div>
            </div>
            {/if}
            <div class="whiteBack rad-big pad-20 zFont-md">
                <h4 class="zFont-lg top-0 text4 boldText">{zThis z="Total Views by Period"}</h4>
                <div id="chart-profile-visit"></div>
                <div class="widthAll centerText padT-20">
                    <div class="zBarPrev zCol-6 padR-5 pointThis" onclick="barDatePrevClicker()"><div class="back7 rad-small"><i class="fas fa-chevron-left"></i></div></div>
                    <div class="zBarNext zCol-6 padL-5 pointThis" onclick="barDateNextClicker()"><div class="back7 rad-small"><i class="fas fa-chevron-right"></i></div></div>
                </div>
            </div>
        </div>
    </div>
{/block}

{block name="zBottom" append}
    <script src="{zLibrary id="apexcharts" file="assets/apexcharts.min.js"}"></script>
    <script>
    $.ajax({
        "async": false,
        "url": "{zLibrary id="apexcharts" file="assets/locales/`$zContent->language->iso_code`.json"}",
        "dataType": "json",
        "success": function (data) {
            window.apexLang = data;
        }
    });

    function dateTable(period, start) {
        var months = window.apexLang.options.shortMonths;
        var days = window.apexLang.options.days;
        var date = new Date("{date('Y/m/d')}");
        if (start) {
            date.setDate(date.getDate() - start);
        }

        var table = [];

        for (let i = 0; i <= (period-1); i++) {
            table.push([days[date.getDay()] + "", date.getDate() + " " + months[date.getMonth()] + " " + date.getFullYear()]);
            date.setDate(date.getDate() - 1);
        }

        return table;
    }

    function apexBarCreate(id, period, data, start, text) {
        var table = dateTable(period, start);

        var options = {
            annotations: {
                position: "back"
            },
            dataLabels: {
                enabled:false
            },
            chart: {
               locales: [window.apexLang],
               defaultLocale: "{$zContent->language->iso_code}",
                type: "bar",
                height: 300
            },
            fill: {
                opacity:1
            },
            plotOptions: {
            },
            series: [{
                name: text ? text : "{zThis z="Visits"}",
                data: data
            }],
            colors: "#435ebe",
            xaxis: {
                categories: table,
            },
        };
        if ($(document.querySelector(id)).length) {
            document.querySelector(id).innerHTML = "";
            var element = new ApexCharts(document.querySelector(id), options);
            element.render();
        }
    }

    function apexLineCreate(id, period, data, color, text, data2) {
        var table = dateTable(period);

        var options = {
        	series: [{
        		name: text ? text : "{zThis z="Visits"}",
        		data: data
        	}],
        	chart: {
        		height: 80,
        		type: "area",
        		toolbar: {
        			show:false,
        		},
        	},
        	colors: [color],
        	stroke: {
        		width: 2,
        	},
        	grid: {
        		show:false,
        	},
        	dataLabels: {
        		enabled: false
        	},
        	xaxis: {
        		type: "date",
        		categories: table,
        		axisBorder: {
        			show:false
        		},
        		axisTicks: {
        			show:false
        		},
                tooltip: {
                    enabled: false
                },
        		labels: {
        			show:false,
        		}
        	},
        	show:false,
        	yaxis: {
        		labels: {
        			show:false,
        		},
        	},
        	tooltip: {
        		x: {
                    formatter: function(val, opts) {
                        return data2 ? table[val-1] + "<br>" + data2[val-1] : table[val-1];
                    }
        		},
        	},
        };

        var element = new ApexCharts(document.querySelector(id), options);
        element.render();
    }

    function barDateNextClicker() {
        window.barDate = window.barDate + (window.next == null ? 7 : 0);
        $.ajax({
            url: "{$zContent->srcFull['admin']}/stats.php",
            type: "post",
            dataType: 'json',
            data: { type:"bar", barDate:window.barDate },
            error:function(result){
                var hey = result.responseText.replace("'", "").replace("'", "");
                apexBarCreate("#chart-profile-visit", 7, JSON.parse(hey), window.barDate);
                window.barDate = window.barDate + 7;
                window.next = true;
            }
        });
    }

    function barDatePrevClicker() {
        window.barDate = window.barDate - (window.barDate - 7 >= 0 ? 7 : 0);
        window.barDate = window.barDate - ((window.next !== null && window.barDate - 7 >= 0) ? 7 : 0);
        $.ajax({
            url: "{$zContent->srcFull['admin']}/stats.php",
            type: "post",
            dataType: 'json',
            data: { type:"bar", barDate:window.barDate },
            error:function(result){
                var hey = result.responseText.replace("'", "").replace("'", "");
                apexBarCreate("#chart-profile-visit", 7, JSON.parse(hey), window.barDate);
                window.next = null;
            }
        });
    }

    function pageCharts() {
        $("#statsTabs").children().each(function() {
            var id_page = $(this).attr("id").split("-")[1];
            var color = $(this).attr("color");

            if ($("#chart-" + id_page).length) {
                $.ajax({
                    url: "{$zContent->srcFull['admin']}/stats.php",
                    type: "post",
                    dataType: 'json',
                    data: { type:"line", id_page:id_page },
                    error:function(result){
                        var hey = result.responseText.replace("'", "").replace("'", "");
                        apexLineCreate(
                            "#chart-" + id_page,
                            12,
                            JSON.parse(hey),
                            color
                        );
                        $("#statsTabs").animate({ opacity: "1"});
                        setTimeout(function() {
                            $("#statsTabs").css("height", "auto");
                        }, 500);
                    }
                });
            }
        });
    }

    function zPageJS() {
        window.barDate = 7;
        window.next = true;
        $("[id^=SvgjsSvg]").remove();

        apexBarCreate("#chart-profile-visit", 7, {json_encode($zTools->zToolsViewsTotalForPeriod("7"))|raw});
        pageCharts();
        {if $z->eCommerce == "enabled"}
        apexLineCreate(
            "#chart-totalOrders",
            12,
            {json_encode($zOrderTools->zOrderTotalForPeriod("12"))|raw},
            "#5350e9", "{zThis z="Order"}", {json_encode($zOrderTools->zOrderGetPricesForPeriod("12"))|raw}
        );
        {/if}

        let tabNum = 0;
        $(".zDateNext").click(function() {
            if ($(this).hasClass("pointThis")) {
                var start = $("#startTabs");
                start.val(Number(start.val()) + 3);
                window.history.replaceState("", "", update_url_param(window.location.href, "page_count", start.val()));

                var prev = $(".zDatePrev");
                if (!prev.hasClass("pointThis")) {
                    prev.removeClass("gray2").addClass("pointThis text4");
                    prev.children().eq(0).removeClass("grayBack1").addClass("back7");
                }

                var next = $(".zDateNext");
                if (next.hasClass("pointThis") && Number(start.val()) + 3 > {$allPagesCount[1]}) {
                    next.addClass("gray2").removeClass("pointThis text4");
                    next.children().eq(0).addClass("grayBack1").removeClass("back7");
                }

                $("#statsTabs").css("height", $("#statsTabs").height() + "px").animate({ opacity: "0"});
                $("#statsTabs").load(window.location.href + " #statsTabs > *", function() {
                    pageCharts();
                });
            }
        });
        $(".zDatePrev").click(function() {
            if ($(this).hasClass("pointThis")) {
                var start = $("#startTabs");
                start.val(Number(start.val()) - 3);
                window.history.replaceState("", "", update_url_param(window.location.href, "page_count", start.val()));

                var prev = $(".zDatePrev");
                if (prev.hasClass("pointThis") && start.val() == 6) {
                    prev.addClass("gray2").removeClass("pointThis text4");
                    prev.children().eq(0).addClass("grayBack1").removeClass("back7");
                }

                var next = $(".zDateNext");
                if (!next.hasClass("pointThis")) {
                    next.removeClass("gray2").addClass("pointThis text4");
                    next.children().eq(0).removeClass("grayBack1").addClass("back7");
                }

                $("#statsTabs").css("height", $("#statsTabs").height() + "px").animate({ opacity: "0"});
                $("#statsTabs").load(window.location.href + " #statsTabs > *", function() {
                    pageCharts();
                });
            }
        });

        // remove additional apexcharts tags
        var styleTags = $("head").find("style");
        if (styleTags.length > 2) {
            $(styleTags[styleTags.length-1]).remove();
        }
    }
    </script>
{/block}
