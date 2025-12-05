<?php
$cache_dir = __DIR__ . '/cache/';
if (!is_dir($cache_dir)) mkdir($cache_dir, 0777, true);

$src    = isset($_GET['src']) ? ltrim($_GET['src'], '/') : '';
$width  = isset($_GET['width']) ? (int)$_GET['width'] : 0;
$height = isset($_GET['height']) ? (int)$_GET['height'] : 0;
$mode   = isset($_GET['mode']) ? $_GET['mode'] : 'contain'; // contain | cover | scale

if (!$src || (!$width && !$height)) die('Invalid parameters');

$source_path = __DIR__ . '/' . $src;
if (!file_exists($source_path)) die('Image not found');

$ext = strtolower(pathinfo($source_path, PATHINFO_EXTENSION));
$cache_file = $cache_dir . md5($src . $width . $height . $mode) . '.' . $ext;

// Nếu cache đã có, trả về luôn
if (file_exists($cache_file)) {
    header('Content-Type: image/' . ($ext === 'jpg' ? 'jpeg' : $ext));
    readfile($cache_file);
    exit;
}

// Tạo ảnh gốc
switch ($ext) {
    case 'jpg':
    case 'jpeg':
        $img = imagecreatefromjpeg($source_path);
        break;
    case 'png':
        $img = imagecreatefrompng($source_path);
        break;
    case 'gif':
        $img = imagecreatefromgif($source_path);
        break;
    case 'webp':
        $img = imagecreatefromwebp($source_path);
        break;
    default:
        die('Unsupported image type');
}

$orig_w = imagesx($img);
$orig_h = imagesy($img);
$ratio_orig = $orig_w / $orig_h;

// ------------------
// CALCULATE SIZE
// ------------------
switch ($mode) {
    case 'cover':
        $ratio_new = $width / $height;
        if ($ratio_orig > $ratio_new) {
            $tmp_w = intval($height * $ratio_orig);
            $tmp_h = $height;
        } else {
            $tmp_w = $width;
            $tmp_h = intval($width / $ratio_orig);
        }
        break;

    case 'scale':
        if ($orig_w > $width || $orig_h > $height) {
            if ($ratio_orig >= 1) {
                $tmp_w = $width;
                $tmp_h = intval($width / $ratio_orig);
            } else {
                $tmp_h = $height;
                $tmp_w = intval($height * $ratio_orig);
            }
        } else {
            $tmp_w = $orig_w;
            $tmp_h = $orig_h;
        }
        break;

    default: // contain
        if ($orig_w > $width || $orig_h > $height) {
            $tmp_w = $width;
            $tmp_h = intval($width / $ratio_orig);
            if ($tmp_h > $height) {
                $tmp_h = $height;
                $tmp_w = intval($height * $ratio_orig);
            }
        } else {
            $tmp_w = $orig_w;
            $tmp_h = $orig_h;
        }
        break;
}

// ------------------
// CREATE TEMP RESIZED IMAGE
// ------------------
$tmp_img = imagecreatetruecolor($tmp_w, $tmp_h);

// Nếu PNG/GIF cần giữ alpha
if (in_array($ext, ['png', 'gif'])) {
    imagesavealpha($tmp_img, true);
    $trans = imagecolorallocatealpha($tmp_img, 0, 0, 0, 127);
    imagefill($tmp_img, 0, 0, $trans);
}

imagecopyresampled($tmp_img, $img, 0, 0, 0, 0, $tmp_w, $tmp_h, $orig_w, $orig_h);

// ------------------
// CREATE FINAL CANVAS (WHITE BACKGROUND)
// ------------------
$final = imagecreatetruecolor($width, $height);
$white = imagecolorallocate($final, 255, 255, 255);
imagefill($final, 0, 0, $white);

// Copy tmp image vào giữa
$x = intval(($width - $tmp_w) / 2);
$y = intval(($height - $tmp_h) / 2);
imagecopy($final, $tmp_img, $x, $y, 0, 0, $tmp_w, $tmp_h);

imagedestroy($tmp_img);

// ------------------
// SAVE CACHE & OUTPUT
// ------------------
switch ($ext) {
    case 'jpg':
    case 'jpeg':
        imagejpeg($final, $cache_file, 100);
        header('Content-Type: image/jpeg');
        break;
    case 'png':
        imagepng($final, $cache_file);
        header('Content-Type: image/png');
        break;
    case 'gif':
        imagegif($final, $cache_file);
        header('Content-Type: image/gif');
        break;
    case 'webp':
        imagewebp($final, $cache_file, 100);
        header('Content-Type: image/webp');
        break;
}

readfile($cache_file);

imagedestroy($img);
imagedestroy($final);
exit;
