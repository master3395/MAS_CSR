{if $tp_reviews|@count > 0}
<section class="mas-customer-service-reviews mas-customer-service-reviews-{$tp_mode|escape}">
  <h3>{$tp_title|escape}</h3>
  <ul>
    {foreach from=$tp_reviews item=review}
      <li>
        <strong>{$review.stars|default:'0'|escape}/5</strong>
        {if isset($review.title) && $review.title ne ''}- {$review.title|escape}{/if}
        {if isset($review.text) && $review.text ne ''}
          <div>{$review.text|escape}</div>
        {/if}
        {if isset($review.consumer.displayName) && $review.consumer.displayName ne ''}
          <small>{$review.consumer.displayName|escape}</small>
        {/if}
      </li>
    {/foreach}
  </ul>
</section>
{/if}

