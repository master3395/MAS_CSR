{$formstart}
<fieldset>
  <legend><strong>{$title_admin_section|escape:'html'}</strong></legend>
  <p class="pagetext">{$help_admin_section nofilter}</p>
  <p class="pageinput">{$input_admin_section}</p>
</fieldset>

<div class="information">
  <fieldset>
    <legend><strong>{$roadmap_title|escape:'html'}</strong></legend>
    <p>{$roadmap_mindset|escape:'html'}</p>
  </fieldset>
</div>

<fieldset>
  <legend><strong>Module UI</strong></legend>
  <p>
    <label><input type="checkbox" name="{$actionid}show_donations_tab" value="1" {if $prefs.show_donations_tab}checked{/if}> Show Donations tab</label>
  </p>
</fieldset>

<p>{$submit}</p>
{$formend}

