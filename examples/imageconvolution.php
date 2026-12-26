<?php

require_once 'bootstrap.php';

$pixelCraft->loadImage('../assets/fox.jpg');

$edge = array(
    array(-1, -1, -1),
    array(-1, 8, -1),
    array(-1, -1, -1)
);

$pixelCraft->imageConvolution($edge, 1, 0);
$pixelCraft->renderImage('jpeg');
