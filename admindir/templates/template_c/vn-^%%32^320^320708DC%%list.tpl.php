<?php /* Smarty version 2.6.30, created on 2025-11-21 10:05:12
         compiled from orders/list.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'orders/list.tpl', 47, false),array('modifier', 'number_format', 'orders/list.tpl', 51, false),)), $this); ?>
<div class="contentmain">
   <div class="main">
      <div class="left_sidebar padding10">
         <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "left.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
      </div>

      <div class="right_content">
         <div class="divright">
            <div class="acti2">
               <button class="add" type="button" id="btnDelete" data-comp="0">
                  <i class="fa fa-trash"></i> Xóa
               </button>
            </div>
         </div>
         <div class="tbtitle2 main-content">
            <form name="f" id="f" method="post" action="">
               <table class="br1 order">
                  <thead>
                     <tr>
                        <th class="width-del" align="center">
                           <input type="checkbox" name="all" id="checkAll" />
                        </th>
                        <th class="width-image" align="center">Mã đơn</th>
                        <th class="width-ttl">Tiêu đề</th>
                        <th class="width-image" align="center">Ngày đặt</th>
                        <th class="width-action" align="center">Tổng tiền</th>
                        <th class="width-action" align="center">Action</th>
                     </tr>
                  </thead>

                  <tbody>
                     <?php $_from = $this->_tpl_vars['view']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['i'] => $this->_tpl_vars['item']):
?>
                     <tr data-id="<?php echo $this->_tpl_vars['item']['id']; ?>
">
                        <td class="brbottom" align="center">
                           <input class="c-item" type="checkbox" name="cid[]" value="<?php echo $this->_tpl_vars['item']['id']; ?>
" />
                        </td>

                        <td class="brbottom" align="center">
                           <?php echo $this->_tpl_vars['item']['id']; ?>

                        </td>

                        <td class="paleft brbottom">
                           <?php echo $this->_tpl_vars['item']['name']; ?>

                        </td>

                        <td class="brbottom" align="center">
                           <?php echo ((is_array($_tmp=$this->_tpl_vars['item']['created_at'])) ? $this->_run_mod_handler('date_format', true, $_tmp, "%d/%m/%Y") : smarty_modifier_date_format($_tmp, "%d/%m/%Y")); ?>

                        </td>

                        <td class="brbottom" align="center">
                           <?php echo ((is_array($_tmp=$this->_tpl_vars['item']['totalend'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 0, ".", ",") : number_format($_tmp, 0, ".", ",")); ?>
 đ
                        </td>

                        <td class="brbottom editorder" align="center">
                           <a href="index.php?do=orders&act=edit&id=<?php echo $this->_tpl_vars['item']['id']; ?>
" title="Chi tiết">
                              Chi tiết
                           </a>
                        </td>
                     </tr>
                     <?php endforeach; endif; unset($_from); ?>
                  </tbody>
               </table>
            </form>
         </div>
      </div>
   </div>
</div>