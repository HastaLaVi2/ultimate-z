<section class="whiteBack rad-big pad-20 zFont-md bottom-20">
            <h4 class="zFont-lg top-0 text4 boldText">{zThis z="E-commerce Options"}</h4>
            <p class="top-0 bottom-0 font-1em">{zThis z="If this is to be an e-commerce network, enable the switch."}</p>
            <form class="zForm zUser-preferences-form" method="POST" role="form" action="{$zContent->base_uri}">
                <input type="text" class="zInput displayNone" value="true" name="e_commerce">
                <div class="padTB-15">
                    <input class="zSwitch" type="checkbox" name="eCommerce" id="eCommerce"
                        {if $z->eCommerce == "enabled"}value="enabled" checked{/if}>
                    <label for="eCommerce">
                        {if $z->eCommerce == "enabled"}
                            {zThis z="Disable e-commerce settings"}
                        {else}
                            {zThis z="Enable e-commerce settings"}
                        {/if}
                    </label>
                    <span class="enable displayNone">{zThis z="Enable e-commerce settings"}</span>
                    <span class="disable displayNone">{zThis z="Disable e-commerce settings"}</span>
                </div>
                <div class="{if $z->eCommerce == "enabled"}{else}displayNone{/if}">
                    <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR padB-15"></div>
                    <h6 class="bottom-10 top-0 zFont-lg">{zThis z="E-commerce Type"}</h6>
                    <div class="zGroup bottom-20">
                        <label class="zAddon" for="e_commerce_type">
                            {zThis z="Select a Type"}
                        </label>
                        <select class="zSelect" id="e_commerce_type" name="type"
                            autocomplete="off">
                            <option disabled>{zThis z="Choose..."}</option>
                            <option value="product" {if $z->eCommerce_type == "product"}selected{/if}>{zThis z="Product*"}</option>
                            <option value="reservation" {if $z->eCommerce_type == "reservation"}selected{/if}>{zThis z="Reservation*"}</option>
                        </select>
                    </div>
                    <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR padB-15"></div>
                    <h6 class="bottom-10 top-0 zFont-lg">{zThis z="Form Settings"}</h6>
                    <ul class="cleanList bottom-10">
                        <li style="padding-left: 0">
                            <div>
                                <input type="checkbox" id="national_id" name="national_id" value="1"
                                    {if $z->eCommerce_national_id}checked{/if}>
                                <label for="national_id">{zThis z="National ID"}</label>
                            </div>
                        </li>
                    </ul>
                    <div class="borderForm boldMin-1 boldNoB boldNoL boldNoR padB-15"></div>
                    <h6 class="bottom-10 top-0 zFont-lg">{zThis z="Maximum Products Per Page"}</h6>
                    <div class="zGroup zNumber" step="1">
                        <input id="maximum_products" type="text" class="zInput index-1" value="{$z->eCommerce_maximum_products}" name="maximum_products">
                    </div>
                    <h6 class="bottom-10 top-10 zFont-lg">{zThis z="Pagination Type"}</h6>
                    <div class="zGroup bottom-20">
                        <label class="zAddon" for="pagination_type">
                            {zThis z="Select a Type"}
                        </label>
                        <select class="zSelect" id="pagination_type" name="pagination_type"
                            autocomplete="off">
                            <option disabled>{zThis z="Choose..."}</option>
                            <option value="scroll" {if $z->eCommerce_pagination == "scroll"}selected{/if}>{zThis z="Infinite scroll"}</option>
                            <option value="page" {if $z->eCommerce_pagination == "page"}selected{/if}>{zThis z="Pagination"}</option>
                        </select>
                    </div>
                </div>
                <button class="zButton primary">{zThis z="Submit"}</button>
            </form>
        </section>
