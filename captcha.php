<?php
// Generates a CAPTCHA image. The answer lives only in the server session.
// Uses PHP's built-in GD fonts (no .ttf needed), enlarged and warped so it is hard for bots to read.
// Keep PHP warnings/notices out of the image bytes (they would corrupt the picture).
ob_start();
ini_set("display_errors", "0");
session_start();
require_once __DIR__ . "/includes/captcha.php";

$code = captcha_new_code();

// Fallback when the GD extension is off: draw the CAPTCHA as an SVG so it still shows.
if (!function_exists("imagecreatetruecolor")) {
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="170" height="56" viewBox="0 0 170 56"><rect width="170" height="56" fill="#f4f9ee"/>';
    for ($i = 0; $i < 6; $i++) {
        $svg .= sprintf('<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="#9db98f" stroke-width="%d"/>',
            random_int(0, 170), random_int(0, 56), random_int(0, 170), random_int(0, 56), random_int(1, 2));
    }
    for ($i = 0; $i < strlen($code); $i++) {
        $svg .= sprintf('<text x="%d" y="%d" font-family="Arial,sans-serif" font-size="%d" font-weight="bold" fill="#2d6a3e" transform="rotate(%d %d %d)">%s</text>',
            12 + $i * 30, random_int(34, 42), random_int(26, 32), random_int(-22, 22), 12 + $i * 30, 36, $code[$i]);
    }
    $svg .= '</svg>';
    ob_end_clean();
    header("Content-Type: image/svg+xml");
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    echo $svg;
    exit;
}

$W = 170; $H = 56;
$img = imagecreatetruecolor($W, $H);
imageantialias($img, true);
$bg = imagecolorallocate($img, 244, 249, 238);
imagefilledrectangle($img, 0, 0, $W, $H, $bg);

// background noise
for ($i = 0; $i < 7; $i++) {
    $c = imagecolorallocate($img, random_int(150, 215), random_int(170, 220), random_int(150, 215));
    imagesetthickness($img, random_int(1, 2));
    imageline($img, random_int(0, $W), random_int(0, $H), random_int(0, $W), random_int(0, $H), $c);
}
for ($i = 0; $i < 120; $i++) {
    $c = imagecolorallocate($img, random_int(120, 210), random_int(140, 210), random_int(120, 210));
    imagesetpixel($img, random_int(0, $W - 1), random_int(0, $H - 1), $c);
}

// each character: draw small, scale up, rotate, paste
$len = strlen($code);
$slot = ($W - 20) / $len;
for ($i = 0; $i < $len; $i++) {
    $cw = 9; $ch = 15;
    $tmp = imagecreatetruecolor($cw, $ch);
    $tbg = imagecolorallocate($tmp, 244, 249, 238);   // same as the page background
    imagefill($tmp, 0, 0, $tbg);
    $fg = imagecolorallocate($tmp, random_int(10, 70), random_int(70, 120), random_int(20, 70));
    imagestring($tmp, 5, 0, 0, $code[$i], $fg);

    $scale = random_int(26, 34) / 10;            // ~2.6x - 3.4x
    $sw = (int)($cw * $scale); $sh = (int)($ch * $scale);
    $big = imagecreatetruecolor($sw, $sh);
    $bbg = imagecolorallocate($big, 244, 249, 238);
    imagefill($big, 0, 0, $bbg);
    imagecopyresampled($big, $tmp, 0, 0, 0, 0, $sw, $sh, $cw, $ch);
    $rot = imagerotate($big, random_int(-22, 22), $bbg);
    $rw = imagesx($rot); $rh = imagesy($rot);

    $x = (int)(10 + $i * $slot + random_int(0, 4));
    $y = (int)(($H - $rh) / 2 + random_int(-4, 4));
    imagecopymerge($img, $rot, $x, $y, 0, 0, $rw, $rh, 100);
    imagedestroy($tmp); imagedestroy($big); imagedestroy($rot);
}

// lines over the text
for ($i = 0; $i < 3; $i++) {
    $c = imagecolorallocate($img, random_int(60, 130), random_int(100, 150), random_int(60, 130));
    imagesetthickness($img, 1);
    imageline($img, 0, random_int(8, $H - 8), $W, random_int(8, $H - 8), $c);
}

ob_end_clean();   // drop anything accidentally printed so far
header("Content-Type: image/png");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
imagepng($img);
imagedestroy($img);
