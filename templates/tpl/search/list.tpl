{if $CheckNull == 0}
<div class="nodate">Không tìm thấy kết quả</div>
{else}
{foreach from=$view item=item}
<div class="products-item">
    <a href="{$path_url}/{$lang_prefix}{$item.unique_key}.html" title="{$item.name_detail}">
        <img src="{$path_url}/{$item.img_thumb_vn}" alt="{$item.name}" class="img-responsive">
    </a>
    <h3>{$item.name_detail}</h3>
    <div class="price">
        {if $item.price > 0}
        <span class="price-current">{$item.price_formatted} ₫</span>
        {else}
        {$contact}
        {/if}
        {if $item.priceold > 0 }
        <span class="price-old">{$item.priceold_formatted} ₫</span>
        {/if}
    </div>
</div>
{/foreach}
{/if}