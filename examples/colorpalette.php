<?php

require_once 'bootstrap.php';

$fileName = 'horse.png';
$imagePath = __DIR__ . '/../assets/' . $fileName;
$pixelCraft->loadImage($imagePath);


$colorMap = $pixelCraft->getColorMap(false);

$buckets = array();
$step = 8;
foreach ($colorMap as $row) {
    foreach ($row as $rgb) {
        $qr = (int)min(255, round($rgb['r'] / $step) * $step);
        $qg = (int)min(255, round($rgb['g'] / $step) * $step);
        $qb = (int)min(255, round($rgb['b'] / $step) * $step);
        $key = $qr . ',' . $qg . ',' . $qb;
        if (!isset($buckets[$key])) {
            $buckets[$key] = array('count' => 0, 'r' => $qr, 'g' => $qg, 'b' => $qb);
        }
        $buckets[$key]['count']++;
    }
}

uasort($buckets, function ($a, $b) {
    return $b['count'] - $a['count'];
});
$topColors = array_values($buckets);
$numColors = count($topColors);
if ($numColors === 0) {
    $pixelCraft->createImage(400, 80);
    $pixelCraft->fill('white');
    $pixelCraft->addColor('black', 0, 0, 0);
    $pixelCraft->setFontSize(16);
    $pixelCraft->drawText(20, 50, 'Color palette: no colors', 'black');
    $pixelCraft->renderImage('png');
    return;
}


$maxCols = 16;
$cols = min($numColors, $maxCols);
$rows = (int)ceil($numColors / $cols);

$padding = 20;
$gap = 8;
$titleH = 40;

$swatchW = $numColors > 32 ? 36 : 52;
$swatchH = $numColors > 32 ? 36 : 52;
$labelH = $numColors > 32 ? 16 : 24;
$fontSizeLabel = $numColors > 32 ? 8 : 10;

$canvasW = $padding * 2 + $cols * $swatchW + ($cols - 1) * $gap;
$canvasH = $titleH + $padding + $rows * ($swatchH + $labelH + $gap) + $padding;

$pixelCraft->createImage($canvasW, $canvasH);
$pixelCraft->fill('white');
$pixelCraft->addColor('black', 0, 0, 0);

foreach ($topColors as $i => $c) {
    $name = 'palette_' . $i;
    $pixelCraft->addColor($name, $c['r'], $c['g'], $c['b']);
}

$pixelCraft->setFontSize(18);
$title = 'Color palette: ' . $fileName . ' (' . $numColors . ' colors)';
$pixelCraft->drawText($padding, $padding + 22, $title, 'black');

for ($i = 0; $i < $numColors; $i++) {
    $row = (int)floor($i / $cols);
    $col = $i % $cols;
    $x = $padding + $col * ($swatchW + $gap);
    $y = $titleH + $padding + $row * ($swatchH + $labelH + $gap);
    $pixelCraft->drawRectangle($x, $y, $x + $swatchW, $y + $swatchH, 'palette_' . $i);
    $hex = $pixelCraft->rgbToHex($topColors[$i]);
    $pixelCraft->setFontSize($fontSizeLabel);
    $pixelCraft->drawText($x, $y + $swatchH + $fontSizeLabel + 2, $hex, 'black');
}

$pixelCraft->renderImage('png');
