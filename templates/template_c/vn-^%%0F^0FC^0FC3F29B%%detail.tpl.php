<?php /* Smarty version 2.6.30, created on 2025-11-28 11:11:08
         compiled from products/detail.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'count', 'products/detail.tpl', 9, false),array('function', 'math', 'products/detail.tpl', 29, false),)), $this); ?>
<main>
  <div class="container">
    <ul class="breadcumb"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'breadcumb.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></ul>
    <!-- Main content -->
    <div class="artseed-body">
      <div class="product-detail">
        <h1 class="ttl01" itemprop="headline"><?php echo $this->_tpl_vars['detail']['name']; ?>
</h1>

        <?php if (count($this->_tpl_vars['product_images']) > 0): ?>
        <div class="product-gallery">
          <?php $_from = $this->_tpl_vars['product_images']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
          <a class="product-gallery__img" data-fancybox="gallery" href="<?php echo $this->_tpl_vars['item']['img_vn']; ?>
">
            <img src="/thumb.php?src=<?php echo $this->_tpl_vars['item']['img_vn']; ?>
&width=300&height=300&mode=cover" title="<?php echo $this->_tpl_vars['item']['name_detail']; ?>
" alt="<?php echo $this->_tpl_vars['item']['name_detail']; ?>
" class="img-cover" loading="lazy">
          </a>
          <?php endforeach; endif; unset($_from); ?>
        </div>
        <?php else: ?>
        <div class="product-gallery">
          <img src="/<?php echo $this->_tpl_vars['detail']['img_thumb_vn']; ?>
?width=700&height=700&mode=scale" title="<?php echo $this->_tpl_vars['detail']['name_detail']; ?>
" alt="<?php echo $this->_tpl_vars['detail']['name_detail']; ?>
" class="img-cover" loading="lazy">
        </div>
        <?php endif; ?>
        <!-- <div class="artseed-detail product-des" itemprop="articleBody">
          <div class="artseed-detail__ttl">Chi tiết sản phẩm</div>
          <?php if (count($this->_tpl_vars['toc']) > 0): ?>
          <div class="detail-toc">
            <div class="detail-toc__ttl">Mục lục bài viết</div>
            <ul class="toc-content">
              <?php $_from = $this->_tpl_vars['toc']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
              <li style="margin-left:<?php echo smarty_function_math(array('equation' => " (x - 2) * 20",'x' => $this->_tpl_vars['item']['level']), $this);?>
px;">
                <a href="#<?php echo $this->_tpl_vars['item']['id']; ?>
" class="hover">
                  <?php echo $this->_tpl_vars['item']['title']; ?>

                </a>
              </li>
              <?php endforeach; endif; unset($_from); ?>
            </ul>
          </div>
          <?php endif; ?>
          <?php echo $this->_tpl_vars['content']; ?>


        </div> -->
        <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'tag.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
      </div>
    </div>
    <?php if (count($this->_tpl_vars['articles_related']) > 0): ?>
    <div class="related-articles">
      <h2 class="ttl02">Công trình khác</h2>
      <div class="p-products">
        <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'products/other.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
      </div>
    </div>
    <?php endif; ?>
    <!-- /.artseed-ftn-body -->
  </div>
</main>