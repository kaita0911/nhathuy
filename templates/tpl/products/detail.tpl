<main>
  <div class="container">
    <ul class="breadcumb">{include file='breadcumb.tpl'}</ul>
    <!-- Main content -->
    <div class="artseed-body">
      <div class="product-detail">
        <h1 class="ttl01" itemprop="headline">{$detail.name}</h1>

        {if $product_images|@count > 0}
        <div class="product-gallery">
          {foreach from=$product_images item=item}
          <a class="product-gallery__img" data-fancybox="gallery" href="{$item.img_vn}">
            <img src="/thumb.php?src={$item.img_vn}&width=300&height=300&mode=cover" title="{$item.name_detail}" alt="{$item.name_detail}" class="img-cover" loading="lazy">
          </a>
          {/foreach}
        </div>
        {else}
        <div class="product-gallery">
          <img src="/{$detail.img_thumb_vn}?width=700&height=700&mode=scale" title="{$detail.name_detail}" alt="{$detail.name_detail}" class="img-cover" loading="lazy">
        </div>
        {/if}
        <!-- <div class="artseed-detail product-des" itemprop="articleBody">
          <div class="artseed-detail__ttl">Chi tiết sản phẩm</div>
          {if $toc|@count > 0}
          <div class="detail-toc">
            <div class="detail-toc__ttl">Mục lục bài viết</div>
            <ul class="toc-content">
              {foreach from=$toc item=item}
              <li style="margin-left:{math equation=" (x - 2) * 20" x=$item.level}px;">
                <a href="#{$item.id}" class="hover">
                  {$item.title}
                </a>
              </li>
              {/foreach}
            </ul>
          </div>
          {/if}
          {$content nofilter}

        </div> -->
        {include file='tag.tpl'}
      </div>
    </div>
    {if $articles_related|@count > 0}
    <div class="related-articles">
      <h2 class="ttl02">Công trình khác</h2>
      <div class="p-products">
        {include file='products/other.tpl'}
      </div>
    </div>
    {/if}
    <!-- /.artseed-ftn-body -->
  </div>
</main>