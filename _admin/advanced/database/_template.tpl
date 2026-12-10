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

{block name="zPageTitle" append}: {DABASE}{/block}

{block name="zTop" append}
    <link rel="stylesheet" href="{$zContent->srcFull["scripts"]}/simple-datatables/style.css">
{/block}

{block name="zContent" append}
    {capture assign=tableUrl}{zPageUrl ID=14}/index.php?table={/capture}
    {capture assign=queryUrl}{zPageUrl ID=12}/index.php?sql={/capture}
    <div class="whiteBack rad-big pad-20 font-16">
        <h4 class="font-19 top-0 text4 boldText index-3">{DABASE} · {count($dbStatus)} {zThis z="tables"}</h4>
        <a href="{zPageUrl ID="12"}" class="zButton index-3 zHov-zShadow5 primary sweet font-16">
            <i class="fas fa-terminal right-10"></i>{zPageName ID="12"}
        </a>
        <div class="top-20"></div>
        <div>
            <table class="zTable" id="zdbTables" per_page="50" no_sort="5-6-7">
                <thead>
                    <tr>
                        <th>{zThis z="Table"}</th>
                        <th>{zThis z="Number of Rows"}</th>
                        <th>{zThis z="Size"}</th>
                        <th>{zThis z="Engine"}</th>
                        <th>{zThis z="Collation"}</th>
                        <th>{zThis z="View / Edit"}</th>
                        <th>{zThis z="Query"}</th>
                        <th>{zThis z="Delete"}</th>
                    </tr>
                </thead>
                <tbody>
                    {foreach from=$dbStatus item=t}
                        <tr>
                            <td><a href="{$tableUrl}{$t.name|escape:'url'}"><b>{$t.name|escape:'html'}</b></a></td>
                            <td>{$t.rows}</td>
                            <td>{if $t.size >= 1048576}{($t.size / 1048576)|string_format:"%.1f"} MB{else}{($t.size / 1024)|string_format:"%.0f"} KB{/if}</td>
                            <td>{$t.engine|escape:'html'}</td>
                            <td>{$t.collation|escape:'html'}</td>
                            <td class="zdb-actions">
                                <a href="{$tableUrl}{$t.name|escape:'url'}" class="zButton zHov-zShadow5 primary sweet">{zThis z="View / Edit"}</a>
                            </td>
                            <td class="zdb-actions">
                                <a href="{$queryUrl}{('SELECT * FROM `'|cat:$t.name|cat:'` LIMIT 100;')|escape:'url'}" class="zButton zHov-zShadow5 primary sweet">{zThis z="Query"}</a>
                            </td>
                            <td class="zdb-actions">
                                {if !in_array($t.name, $defaultTables)}
                                    <button type="button" class="zButton zHov-zShadow5 primary sweet zdbDrop" data-table="{$t.name|escape:'html'}">{zThis z="Delete"}</button>
                                {/if}
                            </td>
                        </tr>
                    {/foreach}
                </tbody>
            </table>
        </div>
    </div>
{/block}

{block name="zBottom" append}
    {include file="{$zContent->src["admin"]}/advanced/_zdb.tpl"}
    <script>
    function zPageJS_dbTables() {
        // delegated: the table pages its rows, so buttons on later pages are new elements
        $(document).off("click.zdbDrop").on("click.zdbDrop", ".zdbDrop", function() {
            var table = $(this).attr("data-table");
            var typed = prompt("{zThis z="This table and all of its rows will be deleted. Type the table name to confirm:"}\n\n" + table);
            if (typed === null) { return; }
            if (typed !== table) { zDB.toast("{zThis z="The table name does not match."}", true); return; }
            zDB.post({ "do": "drop", table: table }).then(function(r) {
                if (r.ok) { zDB.toast(r.message); setTimeout(function() { window.location.reload(); }, 800); } else { zDB.toast(r.error, true); }
            }, function(message) { zDB.toast(message, true); });
        });
    }
    </script>
{/block}
