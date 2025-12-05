<header class="p-header">
  <div class="header-top">
    <div class="container">
      <div class="header-top-wrap">
        <div id="menu-toggle" class="sp"><i class="fa-solid fa-list"></i></div>
        <a class="logo" href="{$path_url}/{$lang_prefix}" title="{$logoHome.name_vn}">
          <img src="/{$logoHome.img_thumb_vn}?width=360&height=90&mode=scale" class="img-responsive" alt="{$logoHome.name_vn}">
        </a>
        <div class="box-search">
          {if $searchengine.open eq 1}
          <input class="input-search" type="text" id="search-keyword" placeholder="Nhập từ khóa..." autocomplete="off">
          <div id="suggestions"></div>
          <i class="fa-solid fa-magnifying-glass"></i>
          {else}
          <form id="searchForm" action="tim-kiem">
            <input type="text" class="input-search" name="keyword" id="keyword" placeholder="Nhập từ khóa..." required>
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
          </form>
          {/if}
        </div>
        {if $alllanguages|@count > 1}
        <div class="lang-switch">
          {foreach from=$alllanguages item=item}
          <a class="ic-lang" href="{$path_url}/{$item.code}" class="">
            <img src="{$path_url}/assets/images/{$item.code}.png" alt="vi">
          </a>
          {/foreach}
        </div>
        {/if}

        <div class="header-hotline pc">
          <i class="fa-solid fa-phone-volume"></i>
          {$hotline.phone} - {$hotline.domain}
        </div>
        {if $showcart.open eq 1}
        <a class="header-cart" href="{$path_url}/cart" class="cart-popover btn" title="Shopping Cart">
          <i class="fa-solid fa-cart-shopping"></i>
          <span id="num-cart">0</span>
        </a>
        {/if}
      </div>
    </div>
  </div>
  <div class="menu menu_mb" id="mobile-menu">
    <div class="container">
      <nav class="menutop">
        <ul>
          <li>
            <a href="{$path_url}/{$lang_prefix}" title="{$home|escape:'html'}">
              {$home|escape:'html'}
            </a>
          </li>
          {foreach from=$menus item=menu}
          <li class="{if $menu.categories|@count > 0}has-sub{/if}">
            <a href="{$path_url}/{$lang_prefix}{$menu.unique_key_detail}">{$menu.name_detail}</a>
            {if $menu.has_sub ==1}
            {if $menu.categories|@count > 0}
            {include file='categories_tree.tpl' categories=$menu.categories level=1}
            <i class="fa-solid fa-angle-down"></i>
            {/if}
            {/if}
          </li>
          {/foreach}
        </ul>
      </nav>
    </div>
  </div>
</header>