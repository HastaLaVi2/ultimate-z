<section class="whiteBack rad-big pad-20 zFont-md bottom-20">
            <h4 class="zFont-lg top-0 text4 boldText">{zThis z="Membership"}</h4>
            <p class="top-0 bottom-0 font-1em">{zThis z="Visitors can sign up, log in and see their account on the site. The account link appears in the menu of the site."}</p>
            <form class="zForm zUser-preferences-form" method="POST" role="form" action="{$zContent->base_uri}">
                <input type="text" class="zInput displayNone" value="true" name="membership">
                <div class="padTB-15">
                    <input class="zSwitch" type="checkbox" name="members" id="members"
                        {if $z->members == "enabled"}value="enabled" checked{/if}>
                    <label for="members">
                        {if $z->members == "enabled"}{zThis z="Disable membership"}{else}{zThis z="Enable membership"}{/if}
                    </label>
                    <span class="enable displayNone">{zThis z="Enable membership"}</span>
                    <span class="disable displayNone">{zThis z="Disable membership"}</span>
                </div>
                <button class="zButton primary">{zThis z="Submit"}</button>
            </form>
        </section>
