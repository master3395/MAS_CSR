{$google_formstart}
<fieldset>
  <legend><strong>Google Customer Reviews</strong></legend>
  <p>
    <label>Merchant ID</label><br>
    <input type="text" name="{$actionid}google_merchant_id" value="{$prefs.google_merchant_id|escape}" size="20">
  </p>
  <p>
    <label><input type="checkbox" name="{$actionid}google_optin_enabled" value="1" {if $prefs.google_optin_enabled}checked{/if}> Enable Opt-in integration</label><br>
    <label><input type="checkbox" name="{$actionid}google_badge_enabled" value="1" {if $prefs.google_badge_enabled}checked{/if}> Enable Badge integration</label>
  </p>
  <p>
    <label>Badge mode</label><br>
    <select name="{$actionid}google_badge_mode">
      {foreach from=$badge_modes key=k item=v}
      <option value="{$k|escape}" {if $prefs.google_badge_mode == $k}selected{/if}>{$v|escape}</option>
      {/foreach}
    </select>
  </p>
  <p>
    <label>Badge custom position</label><br>
    <select name="{$actionid}google_badge_position">
      {foreach from=$badge_positions key=k item=v}
      <option value="{$k|escape}" {if $prefs.google_badge_position == $k}selected{/if}>{$v|escape}</option>
      {/foreach}
    </select>
  </p>
  <p>
    <label>Badge region (country code)</label><br>
    <input type="text" name="{$actionid}google_badge_region" value="{$prefs.google_badge_region|escape}" size="8">
  </p>
  <p>
    <label>Fallback delivery days for Opt-in</label><br>
    <input type="number" min="1" max="90" name="{$actionid}google_optin_delivery_days" value="{$prefs.google_optin_delivery_days|escape}">
  </p>
</fieldset>
<p>{$google_submit}</p>
{$google_formend}

