{* the fields of an address: used on the account page and at checkout *}
<label class="zt-field"><span>{zThis z="Address Name"}</span>
    <input class="zInput" type="text" name="name" placeholder="{zThis z="Home, Work …"}" required></label>
<label class="zt-field"><span>{zThis z="Phone"}</span>
    <input class="zInput" type="tel" name="phone" autocomplete="tel" required></label>
<label class="zt-field"><span>{zThis z="Address"}</span>
    <input class="zInput" type="text" name="address_line_1" autocomplete="address-line1" required></label>
<label class="zt-field"><span>{zThis z="Address (line 2)"}</span>
    <input class="zInput" type="text" name="address_line_2" autocomplete="address-line2"></label>
<div class="zt-row">
    <label class="zt-field"><span>{zThis z="City"}</span>
        <input class="zInput" type="text" name="city" autocomplete="address-level2" required></label>
    <label class="zt-field"><span>{zThis z="Zip Code"}</span>
        <input class="zInput" type="text" name="zip_code" inputmode="numeric" autocomplete="postal-code" required></label>
    <label class="zt-field"><span>{zThis z="Country"}</span>
        <input class="zInput" type="text" name="country" autocomplete="country-name" required></label>
</div>
