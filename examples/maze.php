<?php

require_once 'bootstrap.php';

$cols = 28;
$rows = 28;
$cell = 24;
$margin = 36;
$width = ($margin * 2) + ($cols * $cell);
$height = ($margin * 2) + ($rows * $cell);

$pixelCraft->createImage($width, $height);
$pixelCraft->addColor('bg', 22, 24, 28);
$pixelCraft->addColor('wall', 236, 232, 220);
$pixelCraft->addColor('floor', 34, 38, 46);
$pixelCraft->addColor('start', 72, 168, 96);
$pixelCraft->addColor('finish', 196, 72, 72);
$pixelCraft->addColor('path', 232, 184, 74);
$pixelCraft->fill('bg');

$maze = array();
for ($y = 0; $y < $rows; $y++) {
    $maze[$y] = array();
    for ($x = 0; $x < $cols; $x++) {
        $maze[$y][$x] = array(
            'n' => true,
            'e' => true,
            's' => true,
            'w' => true,
            'visited' => false
        );
    }
}

$stack = array();
$cx = 0;
$cy = 0;
$maze[$cy][$cx]['visited'] = true;
$stack[] = array($cx, $cy);

while (!empty($stack)) {
    $neighbors = array();
    if ($cy > 0 and !$maze[$cy - 1][$cx]['visited']) {
        $neighbors[] = array($cx, $cy - 1, 'n', 's');
    }
    if ($cx < ($cols - 1) and !$maze[$cy][$cx + 1]['visited']) {
        $neighbors[] = array($cx + 1, $cy, 'e', 'w');
    }
    if ($cy < ($rows - 1) and !$maze[$cy + 1][$cx]['visited']) {
        $neighbors[] = array($cx, $cy + 1, 's', 'n');
    }
    if ($cx > 0 and !$maze[$cy][$cx - 1]['visited']) {
        $neighbors[] = array($cx - 1, $cy, 'w', 'e');
    }

    if (!empty($neighbors)) {
        $pick = $neighbors[rand(0, count($neighbors) - 1)];
        $nx = $pick[0];
        $ny = $pick[1];
        $maze[$cy][$cx][$pick[2]] = false;
        $maze[$ny][$nx][$pick[3]] = false;
        $cx = $nx;
        $cy = $ny;
        $maze[$cy][$cx]['visited'] = true;
        $stack[] = array($cx, $cy);
    } else {
        $current = array_pop($stack);
        $cx = $current[0];
        $cy = $current[1];
    }
}

$maze[0][0]['w'] = false;
$maze[$rows - 1][$cols - 1]['e'] = false;

$originX = $margin;
$originY = $margin;

for ($y = 0; $y < $rows; $y++) {
    for ($x = 0; $x < $cols; $x++) {
        $x1 = $originX + ($x * $cell);
        $y1 = $originY + ($y * $cell);
        $x2 = $x1 + $cell;
        $y2 = $y1 + $cell;
        $pixelCraft->drawRectangle($x1, $y1, $x2, $y2, 'floor');
    }
}

$pixelCraft->setLineWidth(2);
for ($y = 0; $y < $rows; $y++) {
    for ($x = 0; $x < $cols; $x++) {
        $x1 = $originX + ($x * $cell);
        $y1 = $originY + ($y * $cell);
        $x2 = $x1 + $cell;
        $y2 = $y1 + $cell;
        if ($maze[$y][$x]['n']) {
            $pixelCraft->drawLine($x1, $y1, $x2, $y1, 'wall');
        }
        if ($maze[$y][$x]['e']) {
            $pixelCraft->drawLine($x2, $y1, $x2, $y2, 'wall');
        }
        if ($maze[$y][$x]['s']) {
            $pixelCraft->drawLine($x1, $y2, $x2, $y2, 'wall');
        }
        if ($maze[$y][$x]['w']) {
            $pixelCraft->drawLine($x1, $y1, $x1, $y2, 'wall');
        }
    }
}

$queue = array();
$prev = array();
$seen = array();
$queue[] = array(0, 0);
$seen['0,0'] = true;
$found = false;

while (!empty($queue) and !$found) {
    $current = array_shift($queue);
    $x = $current[0];
    $y = $current[1];
    if ($x == ($cols - 1) and $y == ($rows - 1)) {
        $found = true;
        break;
    }

    $steps = array();
    if (!$maze[$y][$x]['n']) {
        $steps[] = array($x, $y - 1);
    }
    if (!$maze[$y][$x]['e']) {
        $steps[] = array($x + 1, $y);
    }
    if (!$maze[$y][$x]['s']) {
        $steps[] = array($x, $y + 1);
    }
    if (!$maze[$y][$x]['w']) {
        $steps[] = array($x - 1, $y);
    }

    foreach ($steps as $step) {
        $nx = $step[0];
        $ny = $step[1];
        if ($nx < 0 or $ny < 0 or $nx >= $cols or $ny >= $rows) {
            continue;
        }
        $key = $nx . ',' . $ny;
        if (!isset($seen[$key])) {
            $seen[$key] = true;
            $prev[$key] = array($x, $y);
            $queue[] = array($nx, $ny);
        }
    }
}

$path = array();
$px = $cols - 1;
$py = $rows - 1;
$path[] = array($px, $py);
while (!($px == 0 and $py == 0)) {
    $parent = $prev[$px . ',' . $py];
    $px = $parent[0];
    $py = $parent[1];
    $path[] = array($px, $py);
}

$pixelCraft->setLineWidth(4);
for ($i = count($path) - 1; $i > 0; $i--) {
    $xA = $originX + ($path[$i][0] * $cell) + (int) ($cell / 2);
    $yA = $originY + ($path[$i][1] * $cell) + (int) ($cell / 2);
    $xB = $originX + ($path[$i - 1][0] * $cell) + (int) ($cell / 2);
    $yB = $originY + ($path[$i - 1][1] * $cell) + (int) ($cell / 2);
    $pixelCraft->drawLine($xA, $yA, $xB, $yB, 'path');
}

$pixelCraft->drawRectangle($originX + 6, $originY + 6, $originX + $cell - 6, $originY + $cell - 6, 'start');
$endX = $originX + (($cols - 1) * $cell);
$endY = $originY + (($rows - 1) * $cell);
$pixelCraft->drawRectangle($endX + 6, $endY + 6, $endX + $cell - 6, $endY + $cell - 6, 'finish');

$pixelCraft->renderImage('png');
