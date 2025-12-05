<!DOCTYPE html>
<html lang="vi">


<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
  <meta name="robots" content="INDEX, FOLLOW, NOODP">
  <meta name="Author" content="{$domain.domain}" />
  {if $is_home eq 1 || $is_page eq 1}
  <title>{if $is_page eq 1}{$c_ttl}{else}{$seo.name_vn}{/if}</title>
  <meta name="keywords" content="{$seo.keyword}">
  <meta name="description" content="{$seo.desc}">
  <!-- Mạng xã hội (Open Graph / Twitter Card) -->
  <meta property="og:title" content="{if $is_page eq 1}{$c_ttl}{else}{$seo.name_vn}{/if}">
  <meta property="og:description" content="{$seo.desc}">
  <meta property="og:url" content="{$path_url}{$smarty.server.REQUEST_URI}">
  {else}
  <title>{$c_ttl}</title>
  <meta name="keywords" content="{$seo.keyword}">
  <meta name="description" content="{$seo.des}">
  <!-- Mạng xã hội (Open Graph / Twitter Card) -->
  <meta property="og:title" content="{$c_ttl}">
  <meta property="og:description" content="{$seo.des}">
  <meta property="og:url" content="{$path_url}{$smarty.server.REQUEST_URI}">
  {/if}
  {if $is_home eq 1}
  <meta property="og:image" content="{$path_url}/{$logoHome.img_thumb_vn}">
  {else}
  <meta property="og:image" content="{$path_url}/{$seo.img_thumb_vn}">
  {/if}
  {if $cateInfo.img_vn}
  <meta property="og:image" content="{$path_url}/{$cateInfo.img_vn}">
  {else}
  <meta property="og:image" content="{$path_url}/{$logoHome.img_thumb_vn}">
  {/if}
  <meta name="twitter:card" content="summary_large_image">
  <link rel="shortcut icon" href="{$path_url}/favicon.ico" type="image/x-icon">
  <link rel="canonical" href="{$path_url}{$smarty.server.REQUEST_URI}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
  {literal}
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebPage",
      "name": "{/literal}{$c_ttl}{literal}",
      "url": "{/literal}{$path_url}{$smarty.server.REQUEST_URI}{literal}",
      "description": "{/literal}{$seo.des}{literal}"
    }
  </script>
  {/literal}
</head>