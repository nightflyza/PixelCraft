<?php

require_once 'bootstrap.php';

$width = 900;
$height = 900;
$seedCount = 1200;
$spread = 11.4;
$goldenAngle = 137.507764;
$centerX = $width / 2;
$centerY = $height / 2;

$pixelCraft->createImage($width, $height);
$pixelCraft->addColor('bg', 18, 16, 14);
$pixelCraft->fill('bg');

for ($i = 0; $i < 64; $i++) {
    $t = $i / 63;
    $r = (int) min(255, 92 + (150 * $t));
    $g = (int) min(255, 48 + (150 * $t));
    $b = (int) min(255, 18 + (40 * $t));
    $pixelCraft->addColor('seed_' . $i, $r, $g, $b);
}

for ($n = 0; $n < $seedCount; $n++) {
    $angle = deg2rad($n * $goldenAngle);
    $radius = $spread * sqrt($n);
    $x = $centerX + ($radius * cos($angle));
    $y = $centerY + ($radius * sin($angle));

    $size = 5 + (int) (7 * ($n / $seedCount));
    $colorIndex = (int) floor(($n / ($seedCount - 1)) * 63);
    $pixelCraft->drawArcFilled($x, $y, $size, $size, 0, 360, 'seed_' . $colorIndex, IMG_ARC_PIE);
}

$pixelCraft->renderImage('png');
