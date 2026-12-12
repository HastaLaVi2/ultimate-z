<section class="whiteBack rad-big pad-20 zFont-md top-0">
            <h4 class="zFont-lg top-0 text4 boldText">{zThis z="Time & Number Options"}</h4>
            <form class="zForm zUser-preferences-form" method="POST" role="form" action="{$zContent->base_uri}">
                <input type="text" class="zInput displayNone" value="true" name="time_currency">
                <div class="bottom-20">
                    <h6 class="bottom-10 top-0 zFont-lg">{zThis z="Date Format"}</h6>
                    <div class="zGroup bottom-20">
                        {$dateFormat = "`$z->date_php`;`$z->date_js`"}
                        <label class="zAddon" for="date_format">
                            {zThis z="Select a Type"}
                        </label>
                        <select class="zSelect" id="date_format" name="date_format"
                            autocomplete="off">
                            <option disabled>{zThis z="Choose..."}</option>
                            <option value="d.m.Y;DD.MM.YYYY" {if $dateFormat == "d.m.Y;DD.MM.YYYY"}selected{/if}>{zThis z="European Format"} (31.12.{date("Y")})</option>
                            <option value="m/d/Y;MM/DD/YYYY" {if $dateFormat == "m/d/Y;MM/DD/YYYY"}selected{/if}>{zThis z="American Format"} (12/31/{date("Y")})</option>
                        </select>
                    </div>
                </div>
                <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR padB-15"></div>
                <div class="bottom-20">
                    <h6 class="bottom-10 top-0 zFont-lg">{zThis z="Number Format"}</h6>
                    <div class="zGroup bottom-10">
                        <label class="zAddon" for="currency_thousands_separator">
                            {zThis z="Thousands Separator"}
                        </label>
                        <input id="currency_thousands_separator" type="text" class="zInput index-1" value="{$z->cur_thousands_separator}" name="currency_thousands_separator">
                    </div>
                    <div class="zGroup bottom-10">
                        <label class="zAddon" for="currency_decimals">
                            {zThis z="Decimals"}
                        </label>
                        <input id="currency_decimals" type="text" class="zInput index-1" value="{$z->cur_decimals}" name="currency_decimals">
                    </div>
                    <div class="zGroup bottom-20">
                        <label class="zAddon" for="currency_decimal_point">
                            {zThis z="Decimal Point"}
                        </label>
                        <input id="currency_decimal_point" type="text" class="zInput index-1" value="{$z->cur_decimal_point}" name="currency_decimal_point">
                    </div>
                </div>
                <button class="zButton primary">{zThis z="Submit"}</button>
            </form>
        </section>
