<?php /* Smarty version 2.6.30, created on 2025-12-04 15:16:00
         compiled from main/main.tpl */ ?>
<main>
   <div class="container">
      <?php if ($this->_tpl_vars['keyword']): ?>
      <div class="p-search">
         <div id="keyworded"><span>Tu khoa <?php echo $this->_tpl_vars['keyword']; ?>
</span></div>
         <div class="artseed-ftn-body aws">
            <div class="content-news-main row">
               <div id="viewlist" class="p-products">
               </div>
               <div id="viewpage-search">
               </div>
            </div>
         </div>
      </div>
      <?php endif; ?>
   </div>
   <div class="p-mv">
      <?php $_from = $this->_tpl_vars['view_banner']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
      <div class="item">
         <img src="<?php echo $this->_tpl_vars['item']['img_thumb_vn']; ?>
?width=1920&height=1000&mode=scale" title="<?php echo $this->_tpl_vars['item']['id']; ?>
" alt="<?php echo $this->_tpl_vars['item']['id']; ?>
" fetchpriority="high">
      </div>
      <?php endforeach; endif; unset($_from); ?>
   </div>

   <div class="p-services">
      <div class="container">
         <h2 class="ttl02">Dịch vụ của Nhật Huy Decor</h2>
         <div class="p-services-wrap">
            <?php $_from = $this->_tpl_vars['services_home']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>

            <a class="services-item hover-img" href="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['lang_prefix']; ?>
<?php echo $this->_tpl_vars['item']['unique_key']; ?>
" title="<?php echo $this->_tpl_vars['item']['name_detail']; ?>
">
               <img src="<?php echo $this->_tpl_vars['item']['img_thumb_vn']; ?>
?width=400&height=300&mode=cover" alt="<?php echo $this->_tpl_vars['item']['name_detail']; ?>
" class="img-cover">
               <h3><?php echo $this->_tpl_vars['item']['name_detail']; ?>
</h3>
            </a>

            <?php endforeach; endif; unset($_from); ?>
         </div>
      </div>
   </div>
   <div class="p-product">
      <div class="container">
         <h2 class="ttl02">Dự án đã thi công</h2>
         <div class="p-product-wrap">
            <?php $_from = $this->_tpl_vars['product_new']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
            <div class="product-item">
               <a class="product-item__img hover-img" href="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['lang_prefix']; ?>
<?php echo $this->_tpl_vars['item']['unique_key']; ?>
" title="<?php echo $this->_tpl_vars['item']['name_detail']; ?>
">
                  <img src="<?php echo $this->_tpl_vars['item']['img_thumb_vn']; ?>
?width=300&height=300&mode=cover" alt="<?php echo $this->_tpl_vars['item']['name_detail']; ?>
" class="img-cover">
               </a>
               <h3><a class="product-item__ttl hover" href="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['lang_prefix']; ?>
<?php echo $this->_tpl_vars['item']['unique_key']; ?>
" title="<?php echo $this->_tpl_vars['item']['name_detail']; ?>
"><?php echo $this->_tpl_vars['item']['name_detail']; ?>
</a></h3>
            </div>
            <?php endforeach; endif; unset($_from); ?>
         </div>
      </div>
   </div>
   <div class="p-news">
      <div class="container">
         <h2 class="ttl02">Chia sẻ kinh nghiệm</h2>
         <div class="p-news-wrap js-news">
            <?php $_from = $this->_tpl_vars['news_home']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
            <div class="news-item">
               <a class="news-item__img hover-img" href="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['lang_prefix']; ?>
<?php echo $this->_tpl_vars['item']['unique_key']; ?>
" title="<?php echo $this->_tpl_vars['item']['name_detail']; ?>
">
                  <img src="<?php echo $this->_tpl_vars['item']['img_thumb_vn']; ?>
?width=400&height=300&mode=cover" alt="<?php echo $this->_tpl_vars['item']['name_detail']; ?>
" class="img-cover">
               </a>
               <h3><a class="news-item__ttl hover" href="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['lang_prefix']; ?>
<?php echo $this->_tpl_vars['item']['unique_key']; ?>
" title="<?php echo $this->_tpl_vars['item']['name_detail']; ?>
"><?php echo $this->_tpl_vars['item']['name_detail']; ?>
</a></h3>
               <div class="news-item__short"><?php echo $this->_tpl_vars['item']['short']; ?>
</div>
            </div>
            <?php endforeach; endif; unset($_from); ?>
         </div>
      </div>
   </div>
   <div class="p-partner">
      <div class="container">
         <div class="js-partner">
            <?php $_from = $this->_tpl_vars['view_partner']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
            <div class="item hover-img">
               <img src="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['item']['img_thumb_vn']; ?>
" alt="<?php echo $this->_tpl_vars['item']['id']; ?>
" class="img-scale">
            </div>
            <?php endforeach; endif; unset($_from); ?>
         </div>
      </div>
   </div>
</main>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'popup.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>