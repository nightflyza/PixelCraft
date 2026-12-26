<?php

require_once 'bootstrap.php';

$cols = 16;
$rows = 16;
$tile = 50;
$margin = 40;
$width = ($margin * 2) + ($cols * $tile);
$height = ($margin * 2) + ($rows * $tile);

$pixelCraft->createImage($width, $height);
$pixelCraft->addColor('bg', 16, 18, 22);
$pixelCraft->addColor('ink', 232, 214, 164);
$pixelCraft->addColor('ink2', 92, 168, 176);
$pixelCraft->fill('bg');

$pixelCraft->setLineWidth(3);

for ($y = 0; $y < $rows; $y++) {
    for ($x = 0; $x < $cols; $x++) {
        $px = $margin + ($x * $tile);
        $py = $margin + ($y * $tile);
        $flip = rand(0, 1);
        $colorName = (($x + $y) % 2 == 0) ? 'ink' : 'ink2';

        if ($flip == 0) {
            $pixelCraft->drawArc($px, $py, $tile, $tile, 0, 90, $colorName);
            $pixelCraft->drawArc($px + $tile, $py + $tile, $tile, $tile, 180, 270, $colorName);
            $pixelCraft->drawArc($px, $py, $tile - 16, $tile - 16, 0, 90, $colorName);
            $pixelCraft->drawArc($px + $tile, $py + $tile, $tile - 16, $tile - 16, 180, 270, $colorName);
        } else {
            $pixelCraft->drawArc($px + $tile, $py, $tile, $tile, 90, 180, $colorName);
            $pixelCraft->drawArc($px, $py + $tile, $tile, $tile, 270, 360, $colorName);
            $pixelCraft->drawArc($px + $tile, $py, $tile - 16, $tile - 16, 90, 180, $colorName);
            $pixelCraft->drawArc($px, $py + $tile, $tile - 16, $tile - 16, 270, 360, $colorName);
        }
    }
}

$pixelCraft->renderImage('png');
