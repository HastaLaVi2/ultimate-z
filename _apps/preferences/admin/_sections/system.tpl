<section class="whiteBack rad-big pad-20 zFont-md bottom-20">
            <h4 class="zFont-lg top-0 text4 boldText">{zThis z="Clear Caches"}</h4>
            <p class="top-0 font-1em">
                {zThis z="This action will erase all caches from your website."}</p>
            <form class="zForm zUser-preferences-form" method="POST" role="form" action="{$zContent->base_uri}">
                <input type="text" class="zInput displayNone" value="true" name="clearCache">
                <button class="zButton primary">{zThis z="Clear Caches"}</button>
            </form>
        </section>
<section class="whiteBack rad-big pad-20 zFont-md bottom-20">
            <h4 class="zFont-lg top-0 text4 boldText">{zThis z="Software Update"}</h4>
            <p class="top-0 font-1em">
                {zThis z="Installed version"}: <b>{$zVersion}</b><br>
                {zThis z="Updates come from the signed releases of ultimate Z on GitHub. Your theme, uploads and settings are kept, and the replaced files are backed up in _config/update."}</p>
            <form class="zForm zUser-preferences-form bottom-10" method="POST" role="form" action="{$zContent->base_uri}">
                <input type="text" class="zInput displayNone" value="true" name="checkUpdate">
                <button class="zButton secondary">{zThis z="Check for updates"}</button>
            </form>
            <form class="zForm zSure" method="get" role="form" action="#modalsure">
                <button class="zButton primary">{zThis z="Update"}</button>
            </form>
        </section>
