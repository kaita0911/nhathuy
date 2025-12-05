<?php /* Smarty version 2.6.30, created on 2025-12-04 11:20:05
         compiled from about/list.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'about/list.tpl', 8, false),)), $this); ?>
<div class="f-articles">
    <?php $_from = $this->_tpl_vars['view']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
    <div class="articles">
        <a href="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['lang_prefix']; ?>
<?php echo $this->_tpl_vars['item']['unique_key']; ?>
" title="<?php echo $this->_tpl_vars['item']['name_detail']; ?>
">
            <img src="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['item']['img_thumb_vn']; ?>
" alt="<?php echo $this->_tpl_vars['item']['name']; ?>
" class="img-responsive">
            <h3><?php echo $this->_tpl_vars['item']['name_detail']; ?>
</h3>
        </a>
        <div class="date"><?php echo ((is_array($_tmp=$this->_tpl_vars['item']['dated'])) ? $this->_run_mod_handler('date_format', true, $_tmp, "%d/%m/%Y") : smarty_modifier_date_format($_tmp, "%d/%m/%Y")); ?>
</div>
        <div class="news-desc">
            <?php echo $this->_tpl_vars['item']['short_detail']; ?>

        </div>
    </div>
    <?php endforeach; endif; unset($_from); ?>
</div>
<div id="viewpage" class="pagination"> <?php echo $this->_tpl_vars['pagination']; ?>
</div>