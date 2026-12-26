<?php

require_once 'bootstrap.php';

$pixelCraft->createImage(640, 400);
$pixelCraft->addColor('bg', 18, 20, 26);
$pixelCraft->addColor('frame', 232, 214, 164);
$pixelCraft->addColor('accent', 92, 168, 176);
$pixelCraft->fill('bg');

$pixelCraft->drawRectangle(48, 48, 280, 352, 'accent');
$pixelCraft->setLineWidth(6);
$pixelCraft->drawRectangleOutline(48, 48, 280, 352, 'frame');

$pixelCraft->setLineWidth(3);
$pixelCraft->drawRectangleOutline(320, 48, 592, 180, 'frame');
$pixelCraft->drawRectangleOutline(344, 72, 568, 156, 'accent');
$pixelCraft->drawRectangleOutline(368, 96, 544, 132, 'white');

$pixelCraft->setLineWidth(10);
$pixelCraft->drawRectangleOutline(320, 208, 592, 352, 'accent');
$pixelCraft->setLineWidth(2);
$pixelCraft->drawRectangleOutline(348, 236, 564, 324, 'frame');

$pixelCraft->renderImage('png');
