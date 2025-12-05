<main>
   <div class="container">
      {if $keyword}
      <div class="p-search">
         <div id="keyworded"><span>Tu khoa {$keyword}</span></div>
         <div class="artseed-ftn-body aws">
            <div class="content-news-main row">
               <div id="viewlist" class="p-products">
               </div>
               <div id="viewpage-search">
               </div>
            </div>
         </div>
      </div>
      {/if}
   </div>
   <div class="p-mv">
      {foreach from=$view_banner item=item}
      <div class="item">
         <img src="{$item.img_thumb_vn}?width=1920&height=1000&mode=scale" title="{$item.id}" alt="{$item.id}" fetchpriority="high">
      </div>
      {/foreach}
   </div>

   <div class="p-services">
      <div class="container">
         <h2 class="ttl02">Dịch vụ của Nhật Huy Decor</h2>
         <div class="p-services-wrap">
            {foreach from=$services_home item=item}

            <a class="services-item hover-img" href="{$path_url}/{$lang_prefix}{$item.unique_key}" title="{$item.name_detail}">
               <img src="{$item.img_thumb_vn}?width=400&height=300&mode=cover" alt="{$item.name_detail}" class="img-cover">
               <h3>{$item.name_detail}</h3>
            </a>

            {/foreach}
         </div>
      </div>
   </div>
   <div class="p-product">
      <div class="container">
         <h2 class="ttl02">Dự án đã thi công</h2>
         <div class="p-product-wrap">
            {foreach from=$product_new item=item}
            <div class="product-item">
               <a class="product-item__img hover-img" href="{$path_url}/{$lang_prefix}{$item.unique_key}" title="{$item.name_detail}">
                  <img src="{$item.img_thumb_vn}?width=300&height=300&mode=cover" alt="{$item.name_detail}" class="img-cover">
               </a>
               <h3><a class="product-item__ttl hover" href="{$path_url}/{$lang_prefix}{$item.unique_key}" title="{$item.name_detail}">{$item.name_detail}</a></h3>
            </div>
            {/foreach}
         </div>
      </div>
   </div>
   <div class="p-news">
      <div class="container">
         <h2 class="ttl02">Chia sẻ kinh nghiệm</h2>
         <div class="p-news-wrap js-news">
            {foreach from=$news_home item=item}
            <div class="news-item">
               <a class="news-item__img hover-img" href="{$path_url}/{$lang_prefix}{$item.unique_key}" title="{$item.name_detail}">
                  <img src="{$item.img_thumb_vn}?width=400&height=300&mode=cover" alt="{$item.name_detail}" class="img-cover">
               </a>
               <h3><a class="news-item__ttl hover" href="{$path_url}/{$lang_prefix}{$item.unique_key}" title="{$item.name_detail}">{$item.name_detail}</a></h3>
               <div class="news-item__short">{$item.short}</div>
            </div>
            {/foreach}
         </div>
      </div>
   </div>
   <div class="p-partner">
      <div class="container">
         <div class="js-partner">
            {foreach from=$view_partner item=item}
            <div class="item hover-img">
               <img src="{$path_url}/{$item.img_thumb_vn}" alt="{$item.id}" class="img-scale">
            </div>
            {/foreach}
         </div>
      </div>
   </div>
</main>
{include file='popup.tpl'}