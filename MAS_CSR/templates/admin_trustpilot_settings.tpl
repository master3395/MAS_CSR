{$trustpilot_formstart}

<fieldset>
  <legend><strong>Trustpilot Settings</strong></legend>

  <p>
    <label><input type="checkbox" name="{$actionid}tp_public_enabled" value="1" {if $prefs.tp_public_enabled}checked{/if}> Enable public reviews render</label><br>
    <label><input type="checkbox" name="{$actionid}tp_business_enabled" value="1" {if $prefs.tp_business_enabled}checked{/if}> Enable business API operations</label>
  </p>

  <p>
    <label>Public API key</label><br>
    <input type="text" name="{$actionid}tp_api_key" value="{$prefs.tp_api_key|escape}" size="90">
  </p>

  <p>
    <label>Business OAuth token</label><br>
    <input type="text" name="{$actionid}tp_business_oauth_token" value="{$prefs.tp_business_oauth_token|escape}" size="90">
  </p>

  <p>
    <label>Author business user ID (for reply_create)</label><br>
    <input type="text" name="{$actionid}tp_author_business_user_id" value="{$prefs.tp_author_business_user_id|escape}" size="40">
  </p>

  <p>
    <label>Default language</label><br>
    <input type="text" name="{$actionid}tp_language" value="{$prefs.tp_language|escape}" size="12">
  </p>

  <p>
    <label>Review count (1-20)</label><br>
    <input type="number" min="1" max="20" name="{$actionid}tp_review_count" value="{$prefs.tp_review_count|escape}">
  </p>

  <p>
    <label>Cache TTL seconds</label><br>
    <input type="number" min="30" max="3600" name="{$actionid}tp_cache_ttl" value="{$prefs.tp_cache_ttl|escape}">
  </p>
</fieldset>

<p>{$trustpilot_submit}</p>

{$trustpilot_formend}

