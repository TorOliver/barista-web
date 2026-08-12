<?php
// Prevent PHP error text from corrupting the binary image output
ini_set('display_errors', 0);
error_reporting(0);

$file = isset($_GET["file"]) ? trim($_GET["file"]) : "";
$w = (isset($_GET["w"]) && is_numeric($_GET["w"])) ? (int)$_GET["w"] : 75;
$h = (isset($_GET["h"]) && is_numeric($_GET["h"])) ? (int)$_GET["h"] : 75;

// Construct remote YouTube thumbnail URL
if (!empty($file)) {
    // Handles passing full filename (e.g., "v_id/0.jpg") or raw video ID
    if (strpos($file, '/') === false && strpos($file, '.') === false) {
        $yt_url = "https://img.youtube.com/vi/" . $file . "/0.jpg";
    } else {
        $yt_url = "https://img.youtube.com/vi/" . $file;
    }

    // Set context options for remote stream fetching
    $opts = [
        "http" => [
            "method" => "GET",
            "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n"
        ],
        "ssl" => [
            "verify_peer" => false,
            "verify_peer_name" => false
        ]
    ];
    $context = stream_context_create($opts);

    $data = @file_get_contents($yt_url, false, $context);
    if ($data !== false) {
        $src = @imagecreatefromstring($data);
        if ($src) {
            $orig_w = imagesx($src);
            $orig_h = imagesy($src);

            // Create target thumbnail canvas
            $thumb = imagecreatetruecolor($w, $h);

            // Preserve PNG transparency
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);

            // Calculate center-crop dimensions
            $ratio = max($w / $orig_w, $h / $orig_h);
            $crop_w = (int)ceil($w / $ratio);
            $crop_h = (int)ceil($h / $ratio);
            $crop_x = (int)floor(($orig_w - $crop_w) / 2);
            $crop_y = (int)floor(($orig_h - $crop_h) / 2);

            imagecopyresampled($thumb, $src, 0, 0, $crop_x, $crop_y, $w, $h, $crop_w, $crop_h);

            if (ob_get_length()) {
                ob_clean();
            }

            header('Content-Type: image/png');
            imagepng($thumb);

            imagedestroy($src);
            imagedestroy($thumb);
            exit();
        }
    }
}

// Visual Diagnostic Fallback if YouTube image cannot be retrieved
header('Content-Type: image/png');
$err_img = imagecreatetruecolor($w, $h);
$red = imagecolorallocate($err_img, 200, 50, 50);
$white = imagecolorallocate($err_img, 255, 255, 255);
imagefill($err_img, 0, 0, $red);
imagestring($err_img, 2, 5, 30, "NO FILE", $white);
imagepng($err_img);
imagedestroy($err_img);
exit();
?>