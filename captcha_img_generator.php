<?php
// Generates the CAPTCHA image (requires the GD extension) and stores the code in session
session_start();

$chars = "ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789"; // no ambiguous characters
$code = "";
for ($i = 0; $i < 5; $i++) {
    $code .= $chars[random_int(0, strlen($chars) - 1)];
}
$_SESSION['captcha'] = $code;

$w = 160; $h = 50;
$img = imagecreatetruecolor($w, $h);
$bg = imagecolorallocate($img, 240, 240, 240);
imagefilledrectangle($img, 0, 0, $w, $h, $bg);

// noise lines and dots
for ($i = 0; $i < 6; $i++) {
    $c = imagecolorallocate($img, rand(120, 200), rand(120, 200), rand(120, 200));
    imageline($img, rand(0, $w), rand(0, $h), rand(0, $w), rand(0, $h), $c);
}
for ($i = 0; $i < 150; $i++) {
    $c = imagecolorallocate($img, rand(100, 220), rand(100, 220), rand(100, 220));
    imagesetpixel($img, rand(0, $w), rand(0, $h), $c);
}

// draw characters (built-in font, scaled by position/colour variations)
for ($i = 0; $i < strlen($code); $i++) {
    $c = imagecolorallocate($img, rand(0, 100), rand(0, 100), rand(0, 100));
    imagestring($img, 5, 20 + $i * 25, rand(10, 25), $code[$i], $c);
}

header("Content-Type: image/png");
header("Cache-Control: no-store");
imagepng($img);
imagedestroy($img);
