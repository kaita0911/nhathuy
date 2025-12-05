<?php
require_once(__DIR__ . "/../includes/config.php");
require_once(__DIR__ . "/../includes/get_languages.php");
session_start();

// Lấy từ khóa tìm kiếm
$keyword = trim(isset($_GET['keyword']) ? $_GET['keyword'] : '');
$page = max(1, intval(isset($_GET['page']) ? $_GET['page'] : 1));
$per_Page = 5;
$start = ($page - 1) * $per_Page;

// ===== Điều kiện tìm kiếm =====

$whereDetail = '';
$params = [];
if ($keyword !== '') {
    // Nếu dùng PDO, nên bind parameter
    // $whereDetail = " AND LOWER(d.name) LIKE LOWER(?) ";
    $whereDetail = " AND d.name LIKE ? ";
    $params[] = "%$keyword%"; // ADODB 5.6 style
}

// ===== Lấy tổng số bản ghi =====

$countSql = "SELECT COUNT(*) as total
FROM {$GLOBALS['db_sp']}.articlelist AS a
LEFT JOIN {$GLOBALS['db_sp']}.articlelist_detail AS d
ON a.id = d.articlelist_id AND d.languageid = {$langid}
WHERE a.comp = 2 AND a.active = 1 $whereDetail";

$total = $GLOBALS['sp']->getOne($countSql, $params); // tổng số bản ghi
$total_pages = ceil($total / $per_Page);

///////////
// ===== SQL chính có LIMIT =====
$sql = "SELECT a.id, a.comp, a.num, a.unique_key, a.img_thumb_vn,a.dated,
 d.name AS name_detail, d.unique_key, 
 d.short AS short_detail, 
 d.content AS content_detail, p.price,p.priceold
FROM {$GLOBALS['db_sp']}.articlelist AS a
LEFT JOIN {$GLOBALS['db_sp']}.articlelist_detail AS d
ON a.id = d.articlelist_id AND d.languageid = {$langid}
LEFT JOIN {$GLOBALS['db_sp']}.articlelist_price AS p
ON p.articlelist_id = a.id   -- nối với bảng giá
WHERE a.comp = 2 AND a.active = 1 $whereDetail
ORDER BY a.num DESC LIMIT $start, $per_Page";

$results = $GLOBALS['sp']->getAll($sql, $params);
if (!empty($results)) {
    foreach ($results as &$item) {
        $item['price_formatted']    = isset($item['price']) ? number_format($item['price'], 0, ',', '.') : '';
        $item['priceold_formatted'] = isset($item['priceold']) ? number_format($item['priceold'], 0, ',', '.') : '';
    }
    unset($item);
}

// ===== Gán biến Smarty =====
$smarty->assign([
    'view'        => $results,
    'CheckNull'   => $total,
    'total_pages' => $total_pages,
    'current_page' => $page,
    'keyword'     => $keyword
]);
$keyword = $smarty->fetch("search/key.tpl");
$html = $smarty->fetch("search/list.tpl");
$pagination = $smarty->fetch("search/pagination.tpl");
ob_clean(); // dọn sạch output thừa
echo json_encode([
    'success' => true,
    'html' => $html,
    'keyword' => $keyword,
    'pagination' => $pagination
]);
// Hiển thị template search.tpl
// $smarty->assign('keyword', $keyword);
