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

{block name="zTop" append}
    <link rel="stylesheet" href="{$zContent->srcFull["scripts"]}/simple-datatables/style.css">
{/block}

{block name="zContent" append}
    {$codeUrl = $zContent->srcFull["_main"]|cat:"_admin/code/?open="}
    <nav>
        <ol class="cleanList">
            <li><a href="{zPageUrl ID="17"}" class="inLine zFont-md">
                <i class="fas fa-caret-left"></i>
                {zPageName ID="17"}
            </a></li>
        </ol>
    </nav>

    <div class="whiteBack rad-big pad-20 zFont-md">
        <h4 class="zFont-lg top-0 text4 boldText">{zThis z="Templates"}</h4>
        <p class="top-0">{zThis z="Each template is a folder in _templates. Give it a name you can recognise; the folder is renamed with it."} {zThis z="The site theme is used by the account pages; the pages that used the old site theme move to it."}</p>
        <table class="zTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>{zThis z="Name"}</th>
                    <th>{zThis z="Site Theme"}</th>
                    <th>{zThis z="Folder"}</th>
                    <th>{zThis z="File"}</th>
                    <th data-z-filter="off">{zThis z="Code"}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>—</td>
                    <td>{zThis z="Main Layout"}</td>
                    <td>—</td>
                    <td>—</td>
                    <td><code>_templates/_main.tpl</code></td>
                    <td>
                        <a href="{$codeUrl}_templates/_main.tpl" target="_blank" rel="noopener" class="zButton forceLink primary">
                            <i class="fas fa-code right-5"></i>{zThis z="Edit Code"}
                        </a>
                    </td>
                </tr>
                {foreach from=$zTools->zToolsGetTemplateList($zContent->language->id) item=t}
                    <tr>
                        <td>{$t->id}</td>
                        <td>{$t->name}</td>
                        <td>
                            {if $t->main}
                                <span class="zButton small primary disabled"><i class="fas fa-check"></i> {zThis z="Site Theme"}</span>
                            {else}
                                <form class="zTemplateFolder" method="POST" action="{$zContent->base_uri}">
                                    <input type="hidden" name="siteTheme" value="{$t->id}">
                                    <button class="zButton small secondary">{zThis z="Use as site theme"}</button>
                                </form>
                            {/if}
                        </td>
                        <td>
                            <form class="zGroup zTemplateFolder" method="POST" action="{$zContent->base_uri}" style="min-width: 260px">
                                <input type="hidden" name="renameTemplate" value="{$t->id}">
                                <input type="text" class="zInput" name="folder" value="{$t->folder|escape}" pattern="[a-z][a-z0-9_\-]{literal}{1,39}{/literal}" required>
                                <button class="zButton secondary">{zThis z="Rename"}</button>
                            </form>
                        </td>
                        <td><code>{$t->file}</code>{if !$t->exists} <span class="text2">({zThis z="file not found"})</span>{/if}</td>
                        <td>
                            <a href="{$codeUrl}{$t->file}" target="_blank" rel="noopener" class="zButton forceLink primary">
                                <i class="fas fa-code right-5"></i>{zThis z="Edit Code"}
                            </a>
                        </td>
                    </tr>
                {/foreach}
            </tbody>
        </table>
    </div>
{/block}

{block name="zBottom" append}
    <script>
        function zPageJSTemplates() {
            $(".zTemplateFolder").off("submit").on("submit", function(e) {
                e.preventDefault();
                ajax_request("POST", $(this).attr("action"), $(this).serialize(), function(data) {
                    if (data["type"] == "success") {
                        $("#zContent").load(window.location.href + " #zContent > *", function() {
                            $(this).find("a").click(magicLinks);
                            zPageJSTemplates();
                        });
                    }
                });
            });
        }
    </script>
{/block}
