<footer class="p-footer">
  <div class="container">
    <div class="p-footer-wrap">
      <div class="p-footer-col">
        <h2 class="p-footer-col__ttl">{$footer.name}</h2>
        <p class="p-footer-col__txt">Chuyên thi công trần nhôm, thạch cao, vach ngăn, nhựa giả gỗ trên toàn TPHCM</p>
        <div class="item">
          <i class="fa-solid fa-location-dot"></i> Địa chỉ: {$footer.address}
        </div>
        <div class="item">
          <i class="fa-solid fa-phone"></i> Hotline: <strong>{$footer.hotline}</strong>
        </div>
        <div class="item">
          <i class="fa-solid fa-envelope"></i> Email: {$footer.email}
        </div>

        <ul class="social">
          {if $faceShare.facebook}<li><a href="{$faceShare.facebook}"><i class="fa-brands fa-facebook-f"></i></a></li>{/if}
          {if $faceShare.printest}<li><a href="{$faceShare.printest}"><i class="fa-brands fa-pinterest"></i></a></li>{/if}
          {if $faceShare.instagram}<li><a href="{$faceShare.instagram}"><i class="fa-brands fa-instagram"></i></a></li>{/if}
          {if $faceShare.linkedin}<li><a href="{$faceShare.linkedin}"><i class="fa-brands fa-linkedin-in"></i></a></li>{/if}
          {if $faceShare.youtube}<li><a href="{$faceShare.youtube}"><i class="fa-brands fa-youtube"></i></a></li>{/if}
          {if $faceShare.tiktok}<li><a href="{$faceShare.tiktok}"><i class="fa-brands fa-tiktok"></i></a></li>{/if}
        </ul>

      </div>
      <div class="p-footer-col">
        <h2 class="p-footer-col__ttl">Bảng giá</h2>
        <div class="p-footer-lst">
          {foreach from=$services_home item=item}

          <a class="services-item hover" href="{$path_url}/{$lang_prefix}{$item.unique_key}" title="{$item.name_detail}">
            <i class="fa-solid fa-caret-right"></i> {$item.name_detail}
          </a>

          {/foreach}
        </div>
      </div>
      <div class="p-footer-col">
        <h2 class="p-footer-col__ttl">Bản đồ</h2>
        {$footer.map}
      </div>
    </div>
    <p class="copyright">© Bản quyền thuộc Minh DECOR</p>
  </div>
</footer>
<div id="cart-popup"></div>
<div id="c-loading" class="{if $smarty.session.contact_success} hide{/if}">
  <div id="orderLoading"><svg width="50" height="50" viewBox="0 0 50 50" role="status" aria-label="Đang tải">
      <circle cx="25" cy="25" r="20" fill="none" stroke="#e9eef6" stroke-width="4" />
      <g>
        <path d="M45 25a20 20 0 0 1-20 20" fill="none" stroke="#0b76ff" stroke-width="4" stroke-linecap="round" />
        <animateTransform attributeName="transform"
          type="rotate"
          from="0 25 25"
          to="360 25 25"
          dur="1s"
          repeatCount="indefinite" />
      </g>
    </svg>
  </div>
</div>
<a href="#" class="back-to-top" id="backToTop"><i class="fa-solid fa-angle-up"></i></a>
{include file="social.tpl"}