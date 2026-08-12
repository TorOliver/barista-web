<?php
// Prevent PHP warnings/notices from printing text into the binary image stream
ini_set('display_errors', 0);
error_reporting(0);

// Include WideImage library (checks local folder or uploadify folder)
if (file_exists("Wide/WideImage.php")) {
    require_once "Wide/WideImage.php";
} elseif (file_exists("../uploadify/Wide/WideImage.php")) {
    require_once "../uploadify/Wide/WideImage.php";
}

// Get the image filename safely
$img = isset($_GET["file"]) ? basename($_GET["file"]) : "";

// Get width and height with fallbacks
$w = (isset($_GET["w"]) && is_numeric($_GET["w"])) ? (int)$_GET["w"] : 75;
$h = (isset($_GET["h"]) && is_numeric($_GET["h"])) ? (int)$_GET["h"] : 75;

$imgPath = "../../images/slider/" . $img;

if (!empty($img) && file_exists($imgPath) && class_exists('WideImage')) {
    try {
        // Load and crop image
        $image = WideImage::load($imgPath);
        $thumb = $image->resize($w + 50, $h + 50, 'outside', 'any')->crop('center', 'center', $w, $h);

        // Clear any stray output before sending the binary PNG
        if (ob_get_length()) {
            ob_clean();
        }

        header('Content-Type: image/png');
        $thumb->output('png');
        exit();
    } catch (Exception $e) {
        // Fall through to 404
    }
}

// If file missing or invalid, return HTTP 404
header("HTTP/1.0 404 Not Found");
?>