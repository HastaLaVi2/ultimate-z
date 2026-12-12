<section class="whiteBack rad-big pad-20 zFont-md bottom-20">
            <h4 class="zFont-lg top-0 text4 boldText">{zThis z="E-mail"}</h4>
            <p class="top-0 font-1em">{zThis z="The SMTP server that sends the e-mails of your site (password renewal, orders). Without a server, the mail function of your hosting is used."}</p>
            <form class="zForm zUser-preferences-form" method="POST" role="form" action="{$zContent->base_uri}" autocomplete="off">
                <input type="text" class="zInput displayNone" value="true" name="mailSettings">
                <div class="zGroup bottom-10">
                    <label class="zAddon" for="mail_host">{zThis z="SMTP Server"}</label>
                    <input type="text" class="zInput" id="mail_host" name="host" value="{$zMail.host|escape}" placeholder="smtp.example.com">
                </div>
                <div class="zGroup bottom-10">
                    <label class="zAddon" for="mail_port">{zThis z="Port"}</label>
                    <input type="number" class="zInput" id="mail_port" name="port" value="{$zMail.port|escape}">
                    <select class="zSelect" id="mail_secure" name="secure">
                        <option value="tls" {if $zMail.secure == "tls"}selected{/if}>STARTTLS (587)</option>
                        <option value="ssl" {if $zMail.secure == "ssl"}selected{/if}>SSL/TLS (465)</option>
                        <option value="none" {if $zMail.secure == "none"}selected{/if}>{zThis z="None"} (25)</option>
                    </select>
                </div>
                <div class="zGroup bottom-10">
                    <label class="zAddon" for="mail_username">{zThis z="Username"}</label>
                    <input type="text" class="zInput" id="mail_username" name="username" value="{$zMail.username|escape}" autocomplete="off">
                </div>
                <div class="zGroup bottom-10">
                    <label class="zAddon" for="mail_password">{zThis z="Password"}</label>
                    <input type="password" class="zInput" id="mail_password" name="password" value="" autocomplete="new-password"
                        placeholder="{if $zMail.has_password}{zThis z="Saved, leave empty to keep it"}{/if}">
                </div>
                <div class="zGroup bottom-10">
                    <label class="zAddon" for="mail_from_email">{zThis z="Sender E-mail"}</label>
                    <input type="email" class="zInput" id="mail_from_email" name="from_email" value="{$zMail.from_email|escape}" placeholder="no-reply@{$smarty.server.HTTP_HOST|regex_replace:'/:\d+$/':''|escape}">
                </div>
                <div class="zGroup bottom-20">
                    <label class="zAddon" for="mail_from_name">{zThis z="Sender Name"}</label>
                    <input type="text" class="zInput" id="mail_from_name" name="from_name" value="{$zMail.from_name|escape}" placeholder="{$z->name|escape}">
                </div>
                <button class="zButton primary">{zThis z="Submit"}</button>
            </form>
            <form class="zForm zUser-preferences-form top-10" method="POST" role="form" action="{$zContent->base_uri}">
                <input type="text" class="zInput displayNone" value="true" name="mailTest">
                <button class="zButton secondary">{zThis z="Send a test e-mail to me"}</button>
            </form>
        </section>
