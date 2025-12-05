<?php /* Smarty version 2.6.30, created on 2025-11-29 16:11:06
         compiled from ./head.tpl */ ?>
<!DOCTYPE html>
<html lang="vi">


<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
  <meta name="robots" content="INDEX, FOLLOW, NOODP">
  <meta name="Author" content="<?php echo $this->_tpl_vars['domain']['domain']; ?>
" />
  <?php if ($this->_tpl_vars['is_home'] == 1 || $this->_tpl_vars['is_page'] == 1): ?>
  <title><?php if ($this->_tpl_vars['is_page'] == 1): ?><?php echo $this->_tpl_vars['c_ttl']; ?>
<?php else: ?><?php echo $this->_tpl_vars['seo']['name_vn']; ?>
<?php endif; ?></title>
  <meta name="keywords" content="<?php echo $this->_tpl_vars['seo']['keyword']; ?>
">
  <meta name="description" content="<?php echo $this->_tpl_vars['seo']['desc']; ?>
">
  <!-- Mạng xã hội (Open Graph / Twitter Card) -->
  <meta property="og:title" content="<?php if ($this->_tpl_vars['is_page'] == 1): ?><?php echo $this->_tpl_vars['c_ttl']; ?>
<?php else: ?><?php echo $this->_tpl_vars['seo']['name_vn']; ?>
<?php endif; ?>">
  <meta property="og:description" content="<?php echo $this->_tpl_vars['seo']['desc']; ?>
">
  <meta property="og:url" content="<?php echo $this->_tpl_vars['path_url']; ?>
<?php echo $_SERVER['REQUEST_URI']; ?>
">
  <?php else: ?>
  <title><?php echo $this->_tpl_vars['c_ttl']; ?>
</title>
  <meta name="keywords" content="<?php echo $this->_tpl_vars['seo']['keyword']; ?>
">
  <meta name="description" content="<?php echo $this->_tpl_vars['seo']['des']; ?>
">
  <!-- Mạng xã hội (Open Graph / Twitter Card) -->
  <meta property="og:title" content="<?php echo $this->_tpl_vars['c_ttl']; ?>
">
  <meta property="og:description" content="<?php echo $this->_tpl_vars['seo']['des']; ?>
">
  <meta property="og:url" content="<?php echo $this->_tpl_vars['path_url']; ?>
<?php echo $_SERVER['REQUEST_URI']; ?>
">
  <?php endif; ?>
  <?php if ($this->_tpl_vars['is_home'] == 1): ?>
  <meta property="og:image" content="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['logoHome']['img_thumb_vn']; ?>
">
  <?php else: ?>
  <meta property="og:image" content="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['seo']['img_thumb_vn']; ?>
">
  <?php endif; ?>
  <?php if ($this->_tpl_vars['cateInfo']['img_vn']): ?>
  <meta property="og:image" content="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['cateInfo']['img_vn']; ?>
">
  <?php else: ?>
  <meta property="og:image" content="<?php echo $this->_tpl_vars['path_url']; ?>
/<?php echo $this->_tpl_vars['logoHome']['img_thumb_vn']; ?>
">
  <?php endif; ?>
  <meta name="twitter:card" content="summary_large_image">
  <link rel="shortcut icon" href="<?php echo $this->_tpl_vars['path_url']; ?>
/favicon.ico" type="image/x-icon">
  <link rel="canonical" href="<?php echo $this->_tpl_vars['path_url']; ?>
<?php echo $_SERVER['REQUEST_URI']; ?>
">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
  <?php echo '
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebPage",
      "name": "'; ?>
<?php echo $this->_tpl_vars['c_ttl']; ?>
<?php echo '",
      "url": "'; ?>
<?php echo $this->_tpl_vars['path_url']; ?>
<?php echo $_SERVER['REQUEST_URI']; ?>
<?php echo '",
      "description": "'; ?>
<?php echo $this->_tpl_vars['seo']['des']; ?>
<?php echo '"
    }
  </script>
  '; ?>

</head>