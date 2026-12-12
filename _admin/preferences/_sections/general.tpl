<section class="whiteBack rad-big pad-20 zFont-md">
            <h4 class="zFont-lg top-0 text4 boldText">{zThis z="Site Settings"}</h4>
            <form class="zForm zUser-preferences-form" method="POST" role="form" action="{$zContent->base_uri}">
                <input type="text" class="zInput displayNone" value="true" name="preferences">
                <div class="col-12">
                    <div class="zGroup">
                        <label for="siteName" class="zAddon">
                            {zThis z="Site Name"}
                        </label>
                        <input id="siteName" type="text" class="zInput" value="{$z->name}" aria-label="Username"
                            aria-describedby="basic-addon1" name="site_name">
                    </div>
                    <div class="padTB-15">
                        <input class="zSwitch" type="checkbox" name="enabledSite" id="enabledSite"
                            {if $z->status == "enabled"}value="enabled" checked{/if}>
                        <label for="enabledSite">
                            {if $z->status == "enabled"}
                                {zThis z="Disable site"}
                            {else}
                                {zThis z="Enable site"}
                            {/if}
                        </label>
                        <span class="enable displayNone">{zThis z="Enable site"}</span>
                        <span class="disable displayNone">{zThis z="Disable site"}</span>
                        <div class="zFont-xs">
                            {zThis z="This option will determine whether your website should be open to the internet or not. If this is disabled, the system will recognise your IP and let you see the website, but others will not."}
                        </div>
                    </div>
                    <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR padB-15"></div>
                    <h6 class="bottom-0 top-0 font-1em">{zThis z="404 Error Page"}</h6>
                    <div class="padTB-15">
                        <input class="zSwitch" type="checkbox" name="error_page" id="error_page"
                            value="{if $z->error == "enabled"}enabled{else}disabled{/if}"
                            {if $z->error == "enabled"}checked{/if}>
                        <label for="error_page">
                            {if $z->error == "enabled"}
                                {zThis z="Disable 404 error page"}
                            {else}
                                {zThis z="Enable 404 error page"}
                            {/if}
                        </label>
                        <span class="enable displayNone">{zThis z="Enable 404 error page"}</span>
                        <span class="disable displayNone">{zThis z="Disable 404 error page"}</span>
                        <div class="zFont-xs">
                            {zThis z="This option will determine whether your website should display a 404 error page, or redirect to homepage when an unknown url entered."}
                        </div>
                    </div>
                    <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR padB-15"></div>
                    <h6 class="bottom-0 top-0 font-1em">{zThis z="Enable or Disable Languages on Frontend"}</h6>
                    <div class="padT-10">
                        {assign var=alllangs value=$zTools->zToolsGetAllLangs()}
                        <ul class="cleanList nextToEach bottom-10">
                            {foreach from=$alllangs item=lang}
                                <li style="padding-left: 0">
                                    <div>
                                        <input type="checkbox" id="language{$lang->id}" name="languages[]" value="{$lang->id}"
                                            {if !$lang->disabled}checked{/if}>
                                        <label for="language{$lang->id}">{$lang->name}</label>
                                    </div>
                                </li>
                            {/foreach}
                        </ul>
                    </div>
                    <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR padB-15"></div>
                    <h6 class="bottom-10 top-0 font-1em">{zThis z="Select Login Type for ultimate Z"}</h6>
                    <div class="zGroup bottom-20">
                        <label class="zAddon" for="login_type">
                            {zThis z="Select a Type"}
                        </label>
                        <select class="zSelect" id="login_type" name="login_type"
                            autocomplete="off">
                            <option disabled>{zThis z="Choose..."}</option>
                            <option value="namesurname" {if $z->login_type == "namesurname"}selected{/if}>{zThis z="Name and Surname"}</option>
                            <option value="username" {if $z->login_type == "username"}selected{/if}>{zThis z="Username"}</option>
                        </select>
                    </div>
                    <button class="zButton primary">{zThis z="Submit"}</button>
                </div>
            </form>
        </section>
