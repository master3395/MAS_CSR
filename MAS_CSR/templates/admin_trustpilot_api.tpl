{$api_form_start}
<p>
  <label>Operation</label><br>
  <select name="{$actionid}op">
    <option value="review_private">review_private</option>
    <option value="reply_create">reply_create</option>
    <option value="reply_delete">reply_delete</option>
    <option value="tags_add">tags_add</option>
    <option value="tags_set">tags_set</option>
    <option value="tags_remove">tags_remove</option>
  </select>
</p>
<p>
  <label>Review ID</label><br>
  <input type="text" name="{$actionid}review_id" size="50">
</p>
<p>
  <label>Message (reply_create)</label><br>
  <textarea name="{$actionid}message" rows="3" cols="80"></textarea>
</p>
<p>
  <label>Author business user ID (reply_create)</label><br>
  <input type="text" name="{$actionid}author_business_user_id" size="40">
</p>
<p>
  <label>Tag group (tags_*)</label><br>
  <input type="text" name="{$actionid}tag_group" value="generic" size="20">
</p>
<p>
  <label>Tag value (tags_*)</label><br>
  <input type="text" name="{$actionid}tag_value" size="30">
</p>
<p>{$api_submit}</p>
{$api_form_end}

{if $api_last_result}
<h4>Last API response</h4>
<pre>{$api_last_result|escape}</pre>
{/if}

