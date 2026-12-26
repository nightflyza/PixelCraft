<?php

require_once 'bootstrap.php';

$width = 640;
$height = 400;
$tile = 20;

$pixelCraft->createImage($width, $height);
$pixelCraft->addColor('tileA', 236, 236, 236);
$pixelCraft->addColor('tileB', 196, 196, 196);
$pixelCraft->fill('tileA');

for ($y = 0; $y < $height; $y += $tile) {
    for ($x = 0; $x < $width; $x += $tile) {
        if ((($x / $tile) + ($y / $tile)) % 2 == 0) {
            $pixelCraft->drawRectangle($x, $y, $x + $tile - 1, $y + $tile - 1, 'tileB');
        }
    }
}

$pixelCraft->addColor('glassRed', 220, 48, 48, 55);
$pixelCraft->addColor('glassGreen', 40, 170, 80, 55);
$pixelCraft->addColor('glassBlue', 40, 90, 220, 55);
$pixelCraft->drawArcFilled(230, 190, 220, 220, 0, 360, 'glassRed');
$pixelCraft->drawArcFilled(320, 190, 220, 220, 0, 360, 'glassGreen');
$pixelCraft->drawArcFilled(275, 268, 220, 220, 0, 360, 'glassBlue');

$pixelCraft->addColor('fade0', 20, 20, 20, 0);
$pixelCraft->addColor('fade32', 20, 20, 20, 32);
$pixelCraft->addColor('fade64', 20, 20, 20, 64);
$pixelCraft->addColor('fade96', 20, 20, 20, 96);
$pixelCraft->drawRectangle(40, 24, 160, 72, 'fade0');
$pixelCraft->drawRectangle(176, 24, 296, 72, 'fade32');
$pixelCraft->drawRectangle(312, 24, 432, 72, 'fade64');
$pixelCraft->drawRectangle(448, 24, 568, 72, 'fade96');

$pixelCraft->renderImage('png');
