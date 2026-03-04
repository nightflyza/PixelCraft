<?php

require_once 'bootstrap.php';

$fileName = 'fox.jpg';
$imagePath = __DIR__ . '/../assets/' . $fileName;
$pixelCraft->loadImage($imagePath);

$colorMap = $pixelCraft->getColorMap(false);

$hist = array_fill(0, 256, 0);
foreach ($colorMap as $row) {
    foreach ($row as $rgb) {
        $b = $pixelCraft->rgbToBrightness($rgb);
        $hist[(int)min(255, round($b))]++;
    }
}

$maxCount = max($hist);
if ($maxCount <= 0) {
    $maxCount = 1;
}

// Chart dimensions
$chartW = 512;
$chartH = 280;
$barW = max(1, (int)floor($chartW / 256));
$padding = 40;
$titleH = 36;
$canvasW = $chartW + $padding * 2;
$canvasH = $titleH + $chartH + $padding * 2;

$pixelCraft->createImage($canvasW, $canvasH);
$pixelCraft->fill('white');
$pixelCraft->addColor('black', 0, 0, 0);
$pixelCraft->addColor('grey', 180, 180, 180);
$pixelCraft->addColor('bar', 70, 130, 180);

$pixelCraft->setFontSize(16);
$pixelCraft->drawText($padding, $padding + 20, 'Brightness histogram: ' . $fileName, 'black');

$chartX = $padding;
$chartY = $titleH + $padding;

// Draw axis rectangle
$pixelCraft->setLineWidth(1);
$pixelCraft->drawLine($chartX, $chartY, $chartX + $chartW, $chartY, 'black');
$pixelCraft->drawLine($chartX + $chartW, $chartY, $chartX + $chartW, $chartY + $chartH, 'black');
$pixelCraft->drawLine($chartX + $chartW, $chartY + $chartH, $chartX, $chartY + $chartH, 'black');
$pixelCraft->drawLine($chartX, $chartY + $chartH, $chartX, $chartY, 'black');

// Draw bars
for ($i = 0; $i < 256; $i++) {
    $h = $maxCount > 0 ? (int)round(($hist[$i] / $maxCount) * ($chartH - 2)) : 0;
    if ($h < 1 && $hist[$i] > 0) {
        $h = 1;
    }
    $x1 = $chartX + 1 + $i * $barW;
    $y1 = $chartY + $chartH - $h;
    $x2 = min($chartX + $chartW - 1, $x1 + $barW);
    $y2 = $chartY + $chartH - 1;
    if ($y1 < $y2) {
        $pixelCraft->drawRectangle($x1, $y1, $x2, $y2, 'bar');
    }
}

// Labels
$pixelCraft->setFontSize(10);
$pixelCraft->drawText($chartX, $chartY + $chartH + 18, '0', 'black');
$pixelCraft->drawText($chartX + $chartW - 12, $chartY + $chartH + 18, '255', 'black');

$pixelCraft->renderImage('png');
