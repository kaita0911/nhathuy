<?php
switch ($act) {
    case "detail":
        // ==============================
        // 1️⃣ CHI TIẾT SẢN PHẨM
        // ==============================
        $sql = "
            SELECT a.*, d.*, p.price, p.priceold
            FROM {$GLOBALS['db_sp']}.articlelist AS a
            LEFT JOIN {$GLOBALS['db_sp']}.articlelist_detail AS d
                ON d.articlelist_id = a.id AND d.languageid = {$langid}
            LEFT JOIN {$GLOBALS['db_sp']}.articlelist_price AS p
                ON p.articlelist_id = a.id
            WHERE d.unique_key = '{$cat1}'
        ";
        $rs = $GLOBALS["sp"]->getRow($sql);
        // Lấy nội dung bài viết
        $content = $rs['content'];
        // Gọi hàm tạo mục lục
        list($newContent, $toc) = generate_toc($content);
        //tag
        $tags = [];
        if (!empty($rs['keyword'])) {
            $rawTags = explode(',', $rs['keyword']);
            foreach ($rawTags as $t) {
                $t = trim($t);
                if ($t !== '') {
                    $slug = removeVietnameseTones($t);
                    $tags[] = ['name' => $t, 'slug' => $slug];
                }
            }
        }
        $smarty->assign('tags', $tags);

        if ($rs) {
            $rs['price_formatted']    = !empty($rs['price']) ? number_format($rs['price'], 0, ',', '.') : $contact;
            $rs['priceold_formatted'] = !empty($rs['priceold']) ? number_format($rs['priceold'], 0, ',', '.') : '';
            $smarty->assign("detail", $rs);
            $smarty->assign("seo", $rs);
            $smarty->assign("c_ttl", $rs['name']);
        }

        // ✅ ID sản phẩm
        $rs_id = $GLOBALS['sp']->getRow("
            SELECT articlelist_id 
            FROM {$GLOBALS['db_sp']}.articlelist_detail 
            WHERE unique_key = '{$cat1}' AND languageid = {$langid}
        ");
        $article_id = isset($rs_id['articlelist_id']) ? (int)$rs_id['articlelist_id'] : 0;

        // ✅ Màu sắc
        $sql = "
            SELECT d.name, d.code, d.id
            FROM {$GLOBALS['db_sp']}.articlelist_color AS a
            LEFT JOIN {$GLOBALS['db_sp']}.colors AS d ON d.id = a.color_id
            WHERE a.articlelist_id = {$article_id}
        ";
        $smarty->assign('colors', $GLOBALS["sp"]->GetAll($sql));

        // ✅ Kích thước
        $sql = "
            SELECT d.name, d.id
            FROM {$GLOBALS['db_sp']}.articlelist_size AS a
            LEFT JOIN {$GLOBALS['db_sp']}.size AS d ON d.id = a.size_id
            WHERE a.articlelist_id = {$article_id}
        ";
        $smarty->assign('sizes', $GLOBALS["sp"]->GetAll($sql));

        // ✅ Hình ảnh
        $sql = "
            SELECT *
            FROM {$GLOBALS['db_sp']}.gallery_sp
            WHERE articlelist_id = {$article_id}
            ORDER BY num ASC
        ";
        $smarty->assign('product_images', $GLOBALS['sp']->getAll($sql));

        // ✅ Tin liên quan
        $sql_related = "
            SELECT a.*, d.*, p.price, p.priceold, d.name AS name_detail, d.unique_key AS link_detail
            FROM {$GLOBALS['db_sp']}.articlelist AS a
            INNER JOIN {$GLOBALS['db_sp']}.articlelist_categories AS ac ON ac.articlelist_id = a.id
            LEFT JOIN {$GLOBALS['db_sp']}.articlelist_detail AS d ON d.articlelist_id = a.id AND d.languageid = {$langid}
            LEFT JOIN (
                SELECT articlelist_id, MIN(price) AS price, MIN(priceold) AS priceold
                FROM {$GLOBALS['db_sp']}.articlelist_price
                GROUP BY articlelist_id
            ) AS p ON p.articlelist_id = a.id
            WHERE a.id != {$article_id}
              AND ac.categories_id IN (
                  SELECT categories_id
                  FROM {$GLOBALS['db_sp']}.articlelist_categories
                  WHERE articlelist_id = {$article_id}
              )
              AND a.active = 1
            GROUP BY a.id
            ORDER BY a.num DESC
        ";
        $rs_related = $GLOBALS["sp"]->GetAll($sql_related);

        if (!empty($rs_related)) {
            foreach ($rs_related as &$item) {
                $item['price_formatted']    = !empty($item['price']) ? number_format($item['price'], 0, ',', '.') . '₫' : $contact;
                $item['priceold_formatted'] = !empty($item['priceold']) ? number_format($item['priceold'], 0, ',', '.') . '₫' : '';
            }
        }
        $smarty->assign("articles_related", $rs_related);
        // Gán vào Smarty
        $smarty->assign('content', $newContent);
        $smarty->assign('toc', $toc);
        $template = "products/detail.tpl";
        break;

    // ==============================
    // 2️⃣ DANH SÁCH (SUB + DEFAULT)
    // ==============================
    default:
        $isSub = ($act == 'sub');
        $template = $isSub ? "products/sub.tpl" : "products/view.tpl";
        $joinCate  = $isSub ? "INNER JOIN {$GLOBALS['db_sp']}.articlelist_categories AS ac ON ac.articlelist_id = a.id" : "";
        $whereCate = $isSub ? "AND ac.categories_id = {$cate_id}" : "";
        // ✅ Lấy thông tin danh mục hiện tại
        $sqlCate = "SELECT d.name, d.content
            FROM {$GLOBALS['db_sp']}.categories AS c
            LEFT JOIN {$GLOBALS['db_sp']}.categories_detail AS d
                ON d.categories_id = c.id AND d.languageid = {$langid}
            WHERE c.id = {$cate_id}
            LIMIT 1
            ";
        $cateInfo = $GLOBALS["sp"]->getRow($sqlCate);

        // Gán qua Smarty
        $smarty->assign("cateInfo", $cateInfo);
        // --- SORT ---
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'id_desc';
        $smarty->assign("sort", $sort);

        switch ($sort) {
            case 'price_asc':
                $orderBy = 'p.price ASC';
                break;
            case 'price_desc':
                $orderBy = 'p.price DESC';
                break;
            case 'name_asc':
                $orderBy = 'd.name ASC';
                break;
            case 'name_desc':
                $orderBy = 'd.name DESC';
                break;
            case 'id_asc':
                $orderBy = 'a.id ASC';
                break;
            default:
                $orderBy = 'a.id DESC';
                break;
        }

        // --- PAGINATION ---
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $rs_page = $GLOBALS["sp"]->getRow("SELECT phantrang FROM {$GLOBALS['db_sp']}.component WHERE id = 2");
        $per_Page = !empty($rs_page['phantrang']) ? (int)$rs_page['phantrang'] : 20;
        $start = ($page - 1) * $per_Page;

        // --- QUERY CHÍNH ---
        $sql = "
            SELECT a.id, a.num, a.img_thumb_vn,
                   d.name AS name_detail, d.unique_key, p.price, p.priceold
            FROM {$GLOBALS['db_sp']}.articlelist AS a
            LEFT JOIN {$GLOBALS['db_sp']}.articlelist_detail AS d 
                ON a.id = d.articlelist_id AND d.languageid = {$langid}
            LEFT JOIN {$GLOBALS['db_sp']}.articlelist_price AS p 
                ON p.articlelist_id = a.id
            {$joinCate}
            WHERE a.active = 1 AND a.comp = 2 {$whereCate}
            ORDER BY {$orderBy}
            LIMIT {$start}, {$per_Page}
        ";

        $articles = $GLOBALS['sp']->getAll($sql);
        if (!empty($articles)) {
            foreach ($articles as &$item) {
                $item['price_formatted']    = !empty($item['price']) ? number_format($item['price'], 0, ',', '.') . '₫' : $contact;
                $item['priceold_formatted'] = !empty($item['priceold']) ? number_format($item['priceold'], 0, ',', '.') . '₫' : '';
            }
        }
        $smarty->assign("view", $articles);

        // --- COUNT ---
        $sql_count = "
            SELECT COUNT(*)
            FROM {$GLOBALS['db_sp']}.articlelist AS a
            {$joinCate}
            WHERE a.active = 1 AND a.comp = 2 {$whereCate}
        ";
        $total = (int)$GLOBALS['sp']->getOne($sql_count);
        $totalPages = $total > 0 ? ceil($total / $per_Page) : 1;

        // --- PAGINATION HTML ---
        $baseUrl = strtok($_SERVER["REQUEST_URI"], '?');
        $paginationHtml = renderPagination($page, $totalPages, $baseUrl);

        $smarty->assign(array(
            "totalPages"   => $totalPages,
            "Checkpg"      => $totalPages > 1 ? 1 : 0,
            "currentPage"  => $page,
            "pagination"   => $paginationHtml,
        ));
        break;
        $is_page = 1;
        $smarty->assign('is_page', $is_page);
}

$smarty->assign('do', $do);
$smarty->display("./head.tpl");
$smarty->display("./header.tpl");
$smarty->display($template);
$smarty->display("./footer.tpl");
$smarty->display("./js.tpl");
