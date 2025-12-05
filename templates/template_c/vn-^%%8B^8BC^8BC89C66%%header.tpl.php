<?php /* Smarty version 2.6.30, created on 2025-11-28 09:55:47
         compiled from ./header.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'count', './header.tpl', 21, false),array('modifier', 'escape', './header.tpl', 49, false),)), $this); ?>
<header class="p-header">
  <div class="header-top">
    <div class="container">
      <div class="header-top-wrap">
        <div id="menu-toggle" class="sp"><i class="fa-solid fa-list"></i></div>
        <a class="logo" href="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['lang_prefix']; ?>
" title="<?php echo $this->_tpl_vars['logoHome']['name_vn']; ?>
">
          <img src="/<?php echo $this->_tpl_vars['logoHome']['img_thumb_vn']; ?>
?width=360&height=90&mode=scale" class="img-responsive" alt="<?php echo $this->_tpl_vars['logoHome']['name_vn']; ?>
">
        </a>
        <div class="box-search">
          <?php if ($this->_tpl_vars['searchengine']['open'] == 1): ?>
          <input class="input-search" type="text" id="search-keyword" placeholder="Nhập từ khóa..." autocomplete="off">
          <div id="suggestions"></div>
          <i class="fa-solid fa-magnifying-glass"></i>
          <?php else: ?>
          <form id="searchForm" action="tim-kiem">
            <input type="text" class="input-search" name="keyword" id="keyword" placeholder="Nhập từ khóa..." required>
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
          </form>
          <?php endif; ?>
        </div>
        <?php if (count($this->_tpl_vars['alllanguages']) > 1): ?>
        <div class="lang-switch">
          <?php $_from = $this->_tpl_vars['alllanguages']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
          <a class="ic-lang" href="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['item']['code']; ?>
" class="">
            <img src="<?php echo $this->_tpl_vars['path_url']; ?>
/assets/images/<?php echo $this->_tpl_vars['item']['code']; ?>
.png" alt="vi">
          </a>
          <?php endforeach; endif; unset($_from); ?>
        </div>
        <?php endif; ?>

        <div class="header-hotline pc">
          <i class="fa-solid fa-phone-volume"></i>
          <?php echo $this->_tpl_vars['hotline']['phone']; ?>
 - <?php echo $this->_tpl_vars['hotline']['domain']; ?>

        </div>
        <?php if ($this->_tpl_vars['showcart']['open'] == 1): ?>
        <a class="header-cart" href="<?php echo $this->_tpl_vars['path_url']; ?>
/cart" class="cart-popover btn" title="Shopping Cart">
          <i class="fa-solid fa-cart-shopping"></i>
          <span id="num-cart">0</span>
        </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="menu menu_mb" id="mobile-menu">
    <div class="container">
      <nav class="menutop">
        <ul>
          <li>
            <a href="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['lang_prefix']; ?>
" title="<?php echo ((is_array($_tmp=$this->_tpl_vars['home'])) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')); ?>
">
              <?php echo ((is_array($_tmp=$this->_tpl_vars['home'])) ? $this->_run_mod_handler('escape', true, $_tmp, 'html') : smarty_modifier_escape($_tmp, 'html')); ?>

            </a>
          </li>
          <?php $_from = $this->_tpl_vars['menus']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['menu']):
?>
          <li class="<?php if (count($this->_tpl_vars['menu']['categories']) > 0): ?>has-sub<?php endif; ?>">
            <a href="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['lang_prefix']; ?>
<?php echo $this->_tpl_vars['menu']['unique_key_detail']; ?>
"><?php echo $this->_tpl_vars['menu']['name_detail']; ?>
</a>
            <?php if ($this->_tpl_vars['menu']['has_sub'] == 1): ?>
            <?php if (count($this->_tpl_vars['menu']['categories']) > 0): ?>
            <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'categories_tree.tpl', 'smarty_include_vars' => array('categories' => $this->_tpl_vars['menu']['categories'],'level' => 1)));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
            <i class="fa-solid fa-angle-down"></i>
            <?php endif; ?>
            <?php endif; ?>
          </li>
          <?php endforeach; endif; unset($_from); ?>
        </ul>
      </nav>
    </div>
  </div>
</header>