<?php

require_once 'bootstrap.php';

$order = 6;
$grid = 1;
for ($i = 0; $i < $order; $i++) {
    $grid *= 2;
}
$cell = 12;
$margin = 48;
$width = ($margin * 2) + (($grid - 1) * $cell);
$height = $width;
$pointCount = $grid * $grid;

$pixelCraft->createImage($width, $height);
$pixelCraft->addColor('bg', 16, 18, 22);
$pixelCraft->fill('bg');

for ($i = 0; $i < 64; $i++) {
    $t = $i / 63;
    $r = (int) min(255, 72 + (170 * $t));
    $g = (int) min(255, 150 + (70 * (1 - $t)));
    $b = (int) min(255, 196 - (40 * $t));
    $pixelCraft->addColor('hilbert_' . $i, $r, $g, $b);
}

function hilbertD2xy($n, $d) {
    $x = 0;
    $y = 0;
    $t = $d;

    for ($s = 1; $s < $n; $s *= 2) {
        $rx = 1 & (int) ($t / 2);
        $ry = 1 & ($t ^ $rx);

        if ($ry == 0) {
            if ($rx == 1) {
                $x = $s - 1 - $x;
                $y = $s - 1 - $y;
            }
            $tmp = $x;
            $x = $y;
            $y = $tmp;
        }

        $x += $s * $rx;
        $y += $s * $ry;
        $t = (int) ($t / 4);
    }

    return array($x, $y);
}

$pixelCraft->setLineWidth(2);

$prev = hilbertD2xy($grid, 0);
$prevX = $margin + ($prev[0] * $cell);
$prevY = $margin + ($prev[1] * $cell);

for ($d = 1; $d < $pointCount; $d++) {
    $point = hilbertD2xy($grid, $d);
    $x = $margin + ($point[0] * $cell);
    $y = $margin + ($point[1] * $cell);
    $colorIndex = (int) floor((($d - 1) / ($pointCount - 2)) * 63);
    if ($colorIndex > 63) {
        $colorIndex = 63;
    }
    $pixelCraft->drawLine($prevX, $prevY, $x, $y, 'hilbert_' . $colorIndex);
    $prevX = $x;
    $prevY = $y;
}

$pixelCraft->renderImage('png');
