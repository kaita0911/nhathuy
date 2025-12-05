<?php
//Banner
$rs_banner = $GLOBALS['sp']->getAll("SELECT * FROM {$GLOBALS['db_sp']}.articlelist WHERE active = 1 and comp = 7");
$smarty->assign("view_banner", $rs_banner);

$rs_partner = $GLOBALS['sp']->getAll("SELECT * FROM {$GLOBALS['db_sp']}.articlelist WHERE active = 1 and comp = 29");
$smarty->assign("view_partner", $rs_partner);

$sql = "
SELECT a.img_thumb_vn,
       d.name AS name_detail, d.unique_key
FROM {$GLOBALS['db_sp']}.articlelist AS a
LEFT JOIN {$GLOBALS['db_sp']}.articlelist_detail AS d 
    ON a.id = d.articlelist_id AND d.languageid = {$langid}
WHERE a.active = 1 AND a.comp = 2
ORDER BY a.num DESC
";
$articles = $GLOBALS['sp']->getAll($sql);
if (!empty($articles)) {
    foreach ($articles as &$item) {
        $item['price_formatted']    = !empty($item['price']) ? number_format($item['price'], 0, ',', '.') : '';
        $item['priceold_formatted'] = !empty($item['priceold']) ? number_format($item['priceold'], 0, ',', '.') : '';
    }
}
$smarty->assign("product_new", $articles);
////
$sql = "
SELECT a.img_thumb_vn,
       d.name AS name_detail, d.unique_key, d.short
FROM {$GLOBALS['db_sp']}.articlelist AS a
LEFT JOIN {$GLOBALS['db_sp']}.articlelist_detail AS d 
    ON a.id = d.articlelist_id AND d.languageid = {$langid}
WHERE a.active = 1 AND a.comp = 1
ORDER BY a.num DESC
";
$news_home = $GLOBALS['sp']->getAll($sql);
$smarty->assign("news_home", $news_home);
///

$is_home = 1;
$smarty->assign('is_home', $is_home);

$smarty->display("./head.tpl");
$smarty->display("./header.tpl");
$smarty->display("main/main.tpl");
$smarty->display("./footer.tpl");
$smarty->display("./js.tpl");
