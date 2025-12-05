<?php /* Smarty version 2.6.30, created on 2025-11-21 10:19:07
         compiled from products/sub.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'count', 'products/sub.tpl', 19, false),)), $this); ?>
<main>
   <div class="container">
      <ul class="breadcumb"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'breadcumb.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></ul>
      <div class="c-filter">
         <h1 class="ttl01"> <?php echo $this->_tpl_vars['c_ttl']; ?>
</h1>
         <form method="get" id="filterForm">
            <select name="sort" id="sortSelect">
               <option value="id_desc" <?php if ($this->_tpl_vars['sort'] == 'id_desc'): ?>selected<?php endif; ?>>Mới nhất</option>
               <option value="price_asc" <?php if ($this->_tpl_vars['sort'] == 'price_asc'): ?>selected<?php endif; ?>>Giá tăng dần</option>
               <option value="price_desc" <?php if ($this->_tpl_vars['sort'] == 'price_desc'): ?>selected<?php endif; ?>>Giá giảm dần</option>
               <option value="name_asc" <?php if ($this->_tpl_vars['sort'] == 'name_asc'): ?>selected<?php endif; ?>>Tên A-Z</option>
               <option value="name_desc" <?php if ($this->_tpl_vars['sort'] == 'name_desc'): ?>selected<?php endif; ?>>Tên Z-A</option>
            </select>
         </form>
      </div>
      <?php if ($this->_tpl_vars['cateInfo']['content']): ?>
      <div class="cate-description"><?php echo $this->_tpl_vars['cateInfo']['content']; ?>
</div>
      <?php endif; ?>
      <?php if (count($this->_tpl_vars['view']) > 0): ?>
      <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'products/list.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
      <?php else: ?>
      <div class="no-product">
         <p>Không có sản phẩm nào trong danh mục này.</p>
      </div>
      <?php endif; ?>
   </div>
</main>