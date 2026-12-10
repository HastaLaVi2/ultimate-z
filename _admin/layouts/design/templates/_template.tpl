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
            <li><a href="{zPageUrl ID="17"}" class="inLine font-16">
                <i class="fas fa-caret-left"></i>
                {zPageName ID="17"}
            </a></li>
        </ol>
    </nav>

    <div class="whiteBack rad-big pad-20 font-16">
        <h4 class="font-19 top-0 text4 boldText">{zThis z="Templates"}</h4>
        <table class="zTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>{zThis z="Name"}</th>
                    <th>{zThis z="File"}</th>
                    <th>{zThis z="Code"}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>—</td>
                    <td>{zThis z="Main Layout"}</td>
                    <td><code>_templates/_main.tpl</code></td>
                    <td>
                        <a href="{$codeUrl}_templates/_main.tpl" target="_blank" rel="noopener" class="zButton forceLink zHov-zShadow5 primary sweet">
                            <i class="fas fa-code right-5"></i>{zThis z="Edit Code"}
                        </a>
                    </td>
                </tr>
                {foreach from=$zTools->zToolsGetTemplateList($zContent->language->id) item=t}
                    <tr>
                        <td>{$t->id}</td>
                        <td>{$t->name}</td>
                        <td><code>{$t->file}</code>{if !$t->exists} <span class="text2">({zThis z="file not found"})</span>{/if}</td>
                        <td>
                            <a href="{$codeUrl}{$t->file}" target="_blank" rel="noopener" class="zButton forceLink zHov-zShadow5 primary sweet">
                                <i class="fas fa-code right-5"></i>{zThis z="Edit Code"}
                            </a>
                        </td>
                    </tr>
                {/foreach}
            </tbody>
        </table>
    </div>
{/block}
