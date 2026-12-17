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
    <style>
        .zd { display: flex; flex-direction: column; gap: 20px; }
        .zd-top { display: flex; flex-wrap: wrap; gap: 20px; align-items: stretch; }
        .zd-user { flex: 0 0 300px; max-width: 100%; }
        .zd-user > div { height: 100%; display: flex; flex-direction: column; }
        /* the name sits in the middle of the free space, the log out bar at the bottom */
        .zd-user > div > div:first-child { margin: auto 0; padding-bottom: 40px; }
        .zd-top .zd-filter { flex: 1 1 520px; min-width: 0; align-content: center; }
        .zd-filter { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px 20px; padding: 14px 18px !important; }
        .zd-filter-title { display: flex; align-items: center; gap: 12px; min-width: 200px; }
        .zd-filter-title .zd-icon { flex: 0 0 34px; width: 34px; height: 34px; border-radius: 10px; font-size: 15px; }
        .zd-filter-title h4 { margin: 0; font-size: 15px; line-height: 1.2; }
        .zd-filter-title .zd-period { margin-top: 2px; font-size: 12.5px; line-height: 1.3; }
        .zd-presets { display: flex; flex-wrap: wrap; gap: 6px; }
        .zd-preset { border: 1px solid rgba(67, 94, 190, .25); border-radius: 999px; padding: 4px 11px; font-size: 12px; font-weight: 600; cursor: pointer; line-height: 1.3; }
        .zd-preset.is-active { border-color: transparent; }
        .zd-custom { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
        #zdCustom input.zInput { width: 130px; margin: 0; height: 34px; min-height: 34px; padding: 0 10px; font-size: 13px; }
        .zd-custom .zButton { width: auto; margin: 0; min-height: 34px; height: 34px; padding: 0 16px; font-size: 13px; }
        .zd-custom label { font-size: 12px; font-weight: 600; margin: 0; }
        .zd-filter-row { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px 20px; width: 100%; }
        .zd-group-title { margin: 6px 0 -6px; font-size: 13px; letter-spacing: .06em; text-transform: uppercase; font-weight: 700; }
        .zd-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 16px; }
        .zd-box { display: flex; align-items: flex-start; gap: 14px; padding: 18px; min-width: 0; }
        .zd-icon { flex: 0 0 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 17px; }
        .zd-box-body { min-width: 0; flex: 1; }
        .zd-label { font-size: 13px; font-weight: 600; margin-bottom: 4px; }
        .zd-value { font-size: 22px; font-weight: 700; line-height: 1.25; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .zd-change { font-size: 12px; font-weight: 600; margin-top: 6px; }
        .zd-change.up { color: #0a8f5a; }
        .zd-change.down { color: #dc3545; }
        .zd-change.flat, .zd-hint { color: #8a94a6; }
        .zd-change span { font-weight: 400; color: #8a94a6; }
        .zd-row { display: grid; gap: 20px; grid-template-columns: repeat(12, minmax(0, 1fr)); }
        .zd-span-4 { grid-column: span 4; }
        .zd-span-6 { grid-column: span 6; }
        .zd-span-8 { grid-column: span 8; }
        .zd-span-12 { grid-column: span 12; }
        .zd-card { padding: 20px; min-width: 0; }
        .zd-card h4 { margin: 0 0 12px; }
        .zd-card-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .zd-card-head a h4 { font-size: 14px; }
        .zd-list { list-style: none; margin: 0; padding: 0; }
        .zd-list li { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-top: 1px solid rgba(138, 148, 166, .18); font-size: 14px; }
        .zd-list li:first-child { border-top: 0; }
        .zd-list .zd-main { flex: 1; min-width: 0; }
        .zd-list .zd-main div { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .zd-list .zd-sub { font-size: 12px; color: #8a94a6; }
        .zd-list .zd-num { font-weight: 700; white-space: nowrap; text-align: right; }
        .zd-bar { height: 6px; border-radius: 3px; background: rgba(67, 94, 190, .12); margin-top: 6px; overflow: hidden; }
        .zd-bar i { display: block; height: 100%; background: #435ebe; border-radius: 3px; }
        .zd-rank { flex: 0 0 26px; height: 26px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; }
        .zd-empty { color: #8a94a6; font-size: 14px; padding: 24px 0; text-align: center; }
        .zd-badge { font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 999px; background: rgba(67, 94, 190, .12); color: #435ebe; white-space: nowrap; }
        @media (max-width: 1200px) { .zd-span-4 { grid-column: span 6; } .zd-span-8 { grid-column: span 12; } }
        @media (max-width: 800px) { .zd-span-4, .zd-span-6, .zd-span-8 { grid-column: span 12; } #zdCustom input.zInput { width: 120px; } }
    </style>

    <div class="widthAll zd">
        {* shown by the script below when the web server does not protect _apps (nginx without the rules in the README) *}
        <div id="zdAppsOpen" class="rad-big pad-20" role="alert" style="display:none; background:#fff4e5; border:1px solid #f0a500; color:#7a4b00">
            <b><i class="fas fa-triangle-exclamation"></i> {zThis z="Security warning"}</b><br>
            {zThis z="The files of the applications (_apps) can be opened from the web. The web server does not read .htaccess: add the nginx rules from the README (nginx and Plesk)."}
        </div>
        <div class="zd-top">
        <div class="zd-user">{include file="dashboard/admin/_partials/user_card.tpl"}</div>

        {* the date range: every box, chart and list below follows it *}
        <div class="whiteBack rad-big zd-filter">
            <div class="zd-filter-row">
                <div class="zd-filter-title">
                    <span class="zd-icon back5"><i class="fas fa-calendar-days"></i></span>
                    <div>
                        <h4 class="zFont-lg text4 boldText">{zThis z="Date Range"}</h4>
                        <div class="zd-period text6" title="{zThis z="Previous period"}: {$zDash->prevFrom|date_format:"%d.%m.%Y"} – {$zDash->prevTo|date_format:"%d.%m.%Y"}">
                            <b>{$zDash->from|date_format:"%d.%m.%Y"} – {$zDash->to|date_format:"%d.%m.%Y"}</b>
                            · {$zDash->days} {zThis z="days"}
                        </div>
                    </div>
                </div>
                <form class="zd-custom" id="zdCustom" autocomplete="off">
                    <label for="zdFrom" class="text6">{zThis z="From"}</label>
                    <input type="text" id="zdFrom" name="from" class="zInput" data-iso="{$zDash->from}" autocomplete="off" readonly required>
                    <label for="zdTo" class="text6">{zThis z="To"}</label>
                    <input type="text" id="zdTo" name="to" class="zInput" data-iso="{$zDash->to}" autocomplete="off" readonly required>
                    <button type="submit" class="zButton primary">{zThis z="Apply"}</button>
                </form>
            </div>
            <div class="zd-presets">
                {foreach from=$zDashPresets key=key item=label}
                    <button type="button" class="zd-preset {if $zDash->range == $key}is-active back5 whiteText{else}text4 zHov-grayBack1{/if}" data-range="{$key}">{zThis z=$label}</button>
                {/foreach}
            </div>
        </div>
        </div>

        {* the stat boxes, compared with the previous period of the same length *}
        {foreach from=$zDash->boxes() item=group}
            <h5 class="zd-group-title text6">{$group.title}</h5>
            <div class="zd-grid">
                {foreach from=$group.boxes item=box}
                    <div class="whiteBack rad-big zd-box">
                        <span class="zd-icon" style="background: {$box.color}"><i class="{$box.icon}"></i></span>
                        <div class="zd-box-body">
                            <div class="zd-label text6">{$box.label}</div>
                            <div class="zd-value text4" title="{$box.value}">{$box.value}</div>
                            {if $box.change === false}
                                {if $box.hint}<div class="zd-change zd-hint">{$box.hint}</div>{/if}
                            {elseif $box.change === null}
                                <div class="zd-change up"><i class="fas fa-arrow-up"></i> {zThis z="New"} <span>{zThis z="vs previous period"}</span></div>
                            {elseif $box.change > 0}
                                <div class="zd-change up"><i class="fas fa-arrow-up"></i> %{$box.change} <span>{zThis z="vs previous period"}</span></div>
                            {elseif $box.change < 0}
                                <div class="zd-change down"><i class="fas fa-arrow-down"></i> %{$box.change * -1} <span>{zThis z="vs previous period"}</span></div>
                            {else}
                                <div class="zd-change flat"><i class="fas fa-minus"></i> %0 <span>{zThis z="vs previous period"}</span></div>
                            {/if}
                        </div>
                    </div>
                {/foreach}
            </div>
        {/foreach}

        <div class="zd-row">
            <div class="whiteBack rad-big zd-card zd-span-8">
                <h4 class="zFont-lg text4 boldText">{zThis z="Views and Visitors"}</h4>
                <div id="zdViews"></div>
            </div>
            <div class="whiteBack rad-big zd-card zd-span-4">
                <h4 class="zFont-lg text4 boldText">{zThis z="Views by Weekday"}</h4>
                <div id="zdWeekdays"></div>
            </div>
        </div>

        {if $zDash->eCommerce()}
            <div class="zd-row">
                <div class="whiteBack rad-big zd-card zd-span-6">
                    <h4 class="zFont-lg text4 boldText">{zThis z="Orders and Revenue"}</h4>
                    <div id="zdOrders"></div>
                </div>
                <div class="whiteBack rad-big zd-card zd-span-6" style="display:grid; grid-template-columns:1fr 1fr; gap:10px">
                    <div>
                        <h4 class="zFont-lg text4 boldText">{zThis z="Order Statuses"}</h4>
                        <div id="zdStatuses"></div>
                    </div>
                    <div>
                        <h4 class="zFont-lg text4 boldText">{zThis z="Payment Methods"}</h4>
                        <div id="zdPayments"></div>
                    </div>
                </div>
            </div>
        {/if}

        <div class="zd-row">
            <div class="whiteBack rad-big zd-card zd-span-{if $zDash->members()}6{else}12{/if}">
                <h4 class="zFont-lg text4 boldText">{zThis z="Top Pages"}</h4>
                {$topPages = $zDash->topPages(8)}
                {if $topPages}
                    <ul class="zd-list">
                        {foreach from=$topPages item=page key=key}
                            <li>
                                <span class="zd-rank back7 text4">{$key + 1}</span>
                                <div class="zd-main">
                                    <div class="boldText text4">
                                        {if $page.id > 1000}<a href="{zPageUrl ID=5}/index.php?id_page={$page.id}" class="text4">{$page.name}</a>{else}{$page.name}{/if}
                                    </div>
                                    <div class="zd-sub">{$page.url}</div>
                                    <div class="zd-bar"><i style="width: {$page.share}%"></i></div>
                                </div>
                                <div class="zd-num text4">{$zDash->number($page.views)}<div class="zd-sub">%{$page.share}</div></div>
                            </li>
                        {/foreach}
                    </ul>
                {else}
                    <div class="zd-empty">{zThis z="No data for this period."}</div>
                {/if}
            </div>
            {if $zDash->members()}
            <div class="whiteBack rad-big zd-card zd-span-6">
                <h4 class="zFont-lg text4 boldText">{zThis z="New Users"}</h4>
                <div id="zdUsers"></div>
                {$latestUsers = $zDash->latestUsers(4)}
                {if $latestUsers}
                    <ul class="zd-list">
                        {foreach from=$latestUsers item=user}
                            <li>
                                <span class="zd-rank back7 text4"><i class="fas fa-user"></i></span>
                                <div class="zd-main">
                                    <div class="boldText text4">{$user.name}</div>
                                    <div class="zd-sub">{$user.email}</div>
                                </div>
                                <div class="zd-sub">{$user.date|date_format:"%d.%m.%Y %H:%M"}</div>
                            </li>
                        {/foreach}
                    </ul>
                {/if}
            </div>
            {/if}
        </div>

        {if $zDash->eCommerce()}
            <div class="zd-row">
                <div class="whiteBack rad-big zd-card zd-span-4">
                    <h4 class="zFont-lg text4 boldText">{zThis z="Best-selling Products"}</h4>
                    {$topProducts = $zDash->topProducts(5)}
                    {if $topProducts}
                        <ul class="zd-list">
                            {foreach from=$topProducts item=product key=key}
                                <li>
                                    <span class="zd-rank back7 text4">{$key + 1}</span>
                                    <div class="zd-main">
                                        <div class="boldText text4"><a href="{zPageUrl ID=5}/index.php?id_page={$product.id}" class="text4">{$product.name}</a></div>
                                        <div class="zd-sub">{$product.orders} {zThis z="Orders"}</div>
                                    </div>
                                    <div class="zd-num text4">{$product.revenue}</div>
                                </li>
                            {/foreach}
                        </ul>
                    {else}
                        <div class="zd-empty">{zThis z="No data for this period."}</div>
                    {/if}
                </div>
                <div class="whiteBack rad-big zd-card zd-span-4">
                    <h4 class="zFont-lg text4 boldText">{zThis z="Top Customers"}</h4>
                    {$topCustomers = $zDash->topCustomers(5)}
                    {if $topCustomers}
                        <ul class="zd-list">
                            {foreach from=$topCustomers item=customer key=key}
                                <li>
                                    <span class="zd-rank back7 text4">{$key + 1}</span>
                                    <div class="zd-main">
                                        <div class="boldText text4">{$customer.name}</div>
                                        <div class="zd-sub">{$customer.orders} {zThis z="Orders"}</div>
                                    </div>
                                    <div class="zd-num text4">{$customer.revenue}</div>
                                </li>
                            {/foreach}
                        </ul>
                    {else}
                        <div class="zd-empty">{zThis z="No data for this period."}</div>
                    {/if}
                </div>
                <div class="whiteBack rad-big zd-card zd-span-4">
                    <div class="zd-card-head">
                        <h4 class="zFont-lg text4 boldText">{zThis z="Latest Orders"}</h4>
                        <a href="{zPageUrl ID=25}"><h4 class="text4 boldText">{zThis z="See All"} <i class="fas fa-chevron-right"></i></h4></a>
                    </div>
                    {$latestOrders = $zDash->latestOrders(5)}
                    {if $latestOrders}
                        <ul class="zd-list">
                            {foreach from=$latestOrders item=order}
                                <li>
                                    <div class="zd-main">
                                        <div class="boldText text4"><a href="{zPageUrl ID=30}/?id_order={$order.id}" class="text4">#{$order.id} {$order.name}</a></div>
                                        <div class="zd-sub">{$order.date|date_format:"%d.%m.%Y %H:%M"}</div>
                                    </div>
                                    <div class="zd-num text4">{$order.price}<div>{if $order.status}<span class="zd-badge">{$order.status}</span>{/if}</div></div>
                                </li>
                            {/foreach}
                        </ul>
                    {else}
                        <div class="zd-empty">{zThis z="No data for this period."}</div>
                    {/if}
                </div>
            </div>
        {/if}

        {* chart data for the page script *}
        <script type="application/json" id="zdData">{$zDash->json()|raw}</script>
    </div>
{/block}

{block name="zBottom" append}
    <script src="{zLibrary id="apexcharts" file="assets/apexcharts.min.js"}"></script>
    <script>
    if (!window.apexLang) {
        $.ajax({
            "async": false,
            "url": "{zLibrary id="apexcharts" file="assets/locales/`$zContent->language->iso_code`.json"}",
            "dataType": "json",
            "success": function (data) {
                window.apexLang = data;
            }
        });
    }

    // open the dashboard for another date range, without leaving the admin
    function zdOpen(params) {
        var url = location.pathname + "?" + $.param(params);
        if (typeof updatePage === "function") {
            window.history.pushState({}, "", url);
            updatePage(url);
        } else {
            location.href = url;
        }
    }

    // "2026-12-13" → "13 Ara", "2026-12" → "Ara 2026"
    function zdLabel(key, monthly) {
        var months = window.apexLang ? window.apexLang.options.shortMonths : ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
        var parts = key.split("-");
        return monthly ? months[Number(parts[1]) - 1] + " " + parts[0] : Number(parts[2]) + " " + months[Number(parts[1]) - 1];
    }

    // column charts show every label: keep about "most" of them so they do not overlap
    function zdAxis(labels, most) {
        var step = Math.max(1, Math.ceil(labels.length / most));
        return {
            categories: labels,
            labels: { rotate: 0, formatter: function(value) {
                var index = labels.indexOf(value);
                return index % step === 0 ? value : "";
            } }
        };
    }

    function zdChart(id, options) {
        var element = document.getElementById(id);
        if (!element) { return; }
        element.innerHTML = "";
        options.chart = $.extend({
            locales: window.apexLang ? [window.apexLang] : undefined,
            defaultLocale: window.apexLang ? "{$zContent->language->iso_code}" : undefined,
            toolbar: { show: false },
            fontFamily: "inherit"
        }, options.chart);
        var chart = new ApexCharts(element, options);
        chart.render();
        window.zdCharts.push(chart);
    }

    // is _apps open to the web? (an application's app.json must answer 403, never its content)
    function zdCheckApps() {
        var box = document.getElementById("zdAppsOpen");
        if (!box || !window.fetch) { return; }
        fetch("{$zContent->srcFull['_main']}_apps/dashboard/app.json", { cache: "no-store", credentials: "omit" })
            .then(function(response) { return response.ok ? response.text() : ""; })
            .then(function(body) {
                try { if (JSON.parse(body).id === "dashboard") { box.style.display = "block"; } } catch (e) {}
            })
            .catch(function() {});
    }

    function zPageJS() {
        if (!document.getElementById("zdData")) { return; }
        zdCheckApps();
        (window.zdCharts || []).forEach(function(chart) { try { chart.destroy(); } catch (e) {} });
        window.zdCharts = [];

        var data = JSON.parse(document.getElementById("zdData").textContent);
        var labels = data.labels.map(function(key) { return zdLabel(key, data.monthly); });
        var weekdays = window.apexLang ? window.apexLang.options.shortDays.slice(1).concat(window.apexLang.options.shortDays.slice(0, 1)) : ["Mon","Tue","Wed","Thu","Fri","Sat","Sun"];
        var previous = data.viewsPrevious.slice(-labels.length);
        while (previous.length < labels.length) { previous.unshift(0); }

        zdChart("zdViews", {
            chart: { type: "area", height: 330 },
            series: [
                { name: "{zThis z="Page Views"}", data: data.views },
                { name: "{zThis z="Visitors"}", data: data.visitors },
                { name: "{zThis z="Previous period"}", data: previous }
            ],
            colors: ["#435ebe", "#57caeb", "#b8bfd0"],
            stroke: { curve: "smooth", width: [3, 2, 2], dashArray: [0, 0, 5] },
            fill: { type: "gradient", gradient: { opacityFrom: .35, opacityTo: .02 } },
            dataLabels: { enabled: false },
            xaxis: { categories: labels, tickAmount: Math.min(labels.length, 12), labels: { rotate: 0, hideOverlappingLabels: true } },
            yaxis: { min: 0, forceNiceScale: true, labels: { formatter: function(v) { return Math.round(v); } } },
            legend: { position: "top", horizontalAlign: "right" }
        });

        zdChart("zdWeekdays", {
            chart: { type: "bar", height: 300 },
            series: [{ name: "{zThis z="Page Views"}", data: data.weekdays }],
            colors: ["#9694ff"],
            plotOptions: { bar: { borderRadius: 4, columnWidth: "55%" } },
            dataLabels: { enabled: false },
            xaxis: { categories: weekdays },
            yaxis: { labels: { formatter: function(v) { return Math.round(v); } } }
        });

        if (data.users) {
            zdChart("zdUsers", {
                chart: { type: "bar", height: 200 },
                series: [{ name: "{zThis z="New Users"}", data: data.users }],
                colors: ["#ff7976"],
                plotOptions: { bar: { borderRadius: 3, columnWidth: "60%" } },
                dataLabels: { enabled: false },
                xaxis: zdAxis(labels, 8),
                tooltip: { x: { formatter: function(v, o) { return labels[o.dataPointIndex]; } } },
                yaxis: { min: 0, forceNiceScale: true, labels: { formatter: function(v) { return Math.round(v); } } }
            });
        }

        if (data.orders) {
            zdChart("zdOrders", {
                chart: { type: "line", height: 300 },
                series: [
                    { name: "{zThis z="Orders"}", type: "column", data: data.orders },
                    { name: "{zThis z="Revenue"}", type: "line", data: data.revenue }
                ],
                colors: ["#5350e9", "#008b75"],
                stroke: { width: [0, 3], curve: "smooth" },
                plotOptions: { bar: { borderRadius: 3, columnWidth: "55%" } },
                dataLabels: { enabled: false },
                xaxis: zdAxis(labels, 8),
                tooltip: { shared: true, intersect: false, x: { formatter: function(v, o) { return labels[o.dataPointIndex]; } } },
                yaxis: [
                    { min: 0, forceNiceScale: true, title: { text: "{zThis z="Orders"}" }, labels: { formatter: function(v) { return Math.round(v); } } },
                    { opposite: true, min: 0, forceNiceScale: true, title: { text: "{zThis z="Revenue"}" }, labels: { formatter: function(v) { return data.currency + " " + Math.round(v); } } }
                ],
                legend: { position: "top", horizontalAlign: "right" }
            });

            var donut = function(id, set) {
                if (!set.values.length) {
                    document.getElementById(id).innerHTML = '<div class="zd-empty">{zThis z="No data for this period."}</div>';
                    return;
                }
                zdChart(id, {
                    chart: { type: "donut", height: 240 },
                    series: set.values,
                    labels: set.labels,
                    colors: ["#435ebe", "#57caeb", "#ff7976", "#008b75", "#f0a500", "#9694ff", "#dc3545", "#5350e9"],
                    legend: { position: "bottom" },
                    dataLabels: { enabled: false },
                    plotOptions: { pie: { donut: { size: "65%", labels: { show: true, total: { show: true, label: "{zThis z="Orders"}" } } } } }
                });
            };
            donut("zdStatuses", data.statuses);
            donut("zdPayments", data.payments);
        }

        $(".zd-preset").off("click").on("click", function() {
            zdOpen({ range: $(this).attr("data-range") });
        });
        $("#zdCustom").off("submit").on("submit", function(e) {
            e.preventDefault();
            zdOpen({ from: zdIso($("#zdFrom")), to: zdIso($("#zdTo")) });
        });
        // the date pickers of the site (calentim), the dates travel as Y-m-d
        var zdFormat = "{$z->date_js|upper}";
        function zdIso($input) { var m = moment($input.val(), zdFormat, true); return m.isValid() ? m.format("YYYY-MM-DD") : $input.attr("data-iso"); }
        $("#zdFrom, #zdTo").each(function() {
            var $input = $(this), date = moment($input.attr("data-iso"), "YYYY-MM-DD");
            $input.val(date.format(zdFormat));
            $input.calentim({
                format: zdFormat, singleDate: true, calendarCount: 1, startDate: date, maxDate: moment(),
                autoCloseOnSelect: true, showHeader: false, showFooter: false, showTimePickers: false,
                locale: "{$zContent->language->iso_code}", startOnMonday: true, showOn: "bottom", autoAlign: true
            });
        });
    }
    </script>
{/block}
