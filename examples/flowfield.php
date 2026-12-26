<?php

require_once 'bootstrap.php';

$width = 900;
$height = 900;
$particleCount = 900;
$steps = 90;
$noiseScale = 0.0038;
$stepSize = 2.4;

$pixelCraft->createImage($width, $height);
$pixelCraft->addColor('bg', 12, 14, 18);
$pixelCraft->fill('bg');

function generatePermutation($seed = null) {
    if ($seed !== null) {
        srand($seed);
    }

    $permutation = array();
    for ($i = 0; $i < 256; $i++) {
        $permutation[$i] = $i;
    }

    for ($i = 255; $i > 0; $i--) {
        $j = rand(0, $i);
        $temp = $permutation[$i];
        $permutation[$i] = $permutation[$j];
        $permutation[$j] = $temp;
    }

    for ($i = 0; $i < 256; $i++) {
        $permutation[256 + $i] = $permutation[$i];
    }

    return $permutation;
}

function fade($t) {
    return $t * $t * $t * ($t * ($t * 6 - 15) + 10);
}

function lerp($t, $a, $b) {
    return $a + $t * ($b - $a);
}

function grad2D($hash, $x, $y) {
    $hash = $hash & 15;
    $u = $hash < 8 ? $x : $y;
    $v = $hash < 4 ? $y : ($hash == 12 || $hash == 14 ? $x : 0);
    return (($hash & 1) == 0 ? $u : -$u) + (($hash & 2) == 0 ? $v : -$v);
}

function perlinNoise2D($x, $y, $permutation) {
    $X = (int) floor($x) & 255;
    $Y = (int) floor($y) & 255;
    $x -= floor($x);
    $y -= floor($y);
    $u = fade($x);
    $v = fade($y);

    $A = $permutation[$X] + $Y;
    $AA = $permutation[$A];
    $AB = $permutation[$A + 1];
    $B = $permutation[$X + 1] + $Y;
    $BA = $permutation[$B];
    $BB = $permutation[$B + 1];

    return lerp($v, lerp($u, grad2D($AA, $x, $y), grad2D($BA, $x - 1, $y)),
                lerp($u, grad2D($AB, $x, $y - 1), grad2D($BB, $x - 1, $y - 1)));
}

for ($i = 0; $i < 64; $i++) {
    $t = $i / 63;
    $r = (int) min(255, 40 + (200 * $t));
    $g = (int) min(255, 90 + (120 * (1 - abs($t - 0.45))));
    $b = (int) min(255, 170 - (90 * $t));
    $pixelCraft->addColor('flow_' . $i, $r, $g, $b);
}

$permutation = generatePermutation();
$pixelCraft->setLineWidth(1);

for ($p = 0; $p < $particleCount; $p++) {
    $x = rand(0, $width - 1);
    $y = rand(0, $height - 1);

    for ($s = 0; $s < $steps; $s++) {
        $noise = perlinNoise2D($x * $noiseScale, $y * $noiseScale, $permutation);
        $angle = $noise * 4 * M_PI;
        $nx = $x + (cos($angle) * $stepSize);
        $ny = $y + (sin($angle) * $stepSize);

        if ($nx < 0 or $ny < 0 or $nx >= $width or $ny >= $height) {
            break;
        }

        $colorIndex = (int) floor((($noise + 1) / 2) * 63);
        if ($colorIndex < 0) {
            $colorIndex = 0;
        }
        if ($colorIndex > 63) {
            $colorIndex = 63;
        }

        $pixelCraft->drawLine($x, $y, $nx, $ny, 'flow_' . $colorIndex);
        $x = $nx;
        $y = $ny;
    }
}

$pixelCraft->renderImage('png');
