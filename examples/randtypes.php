<?php

require_once 'bootstrap.php';

/**
 * Returns PHP random APIs with runtime availability flags.
 * Compatible with PHP 5.3 - 8.5.
 *
 * @return array
 */
function detectPhpRandTypes() {
    $randHint = 'libc generator';
    if (version_compare(PHP_VERSION, '7.1.0', '>=')) {
        $randHint = 'alias of mt_rand()';
    }

    $lcgHint = 'combined LCG';
    if (version_compare(PHP_VERSION, '8.4.0', '>=')) {
        $lcgHint = 'combined LCG, deprecated';
    }

    $types = array();
    $types[] = array(
        'id' => 'rand',
        'label' => 'rand()',
        'supported' => function_exists('rand'),
        'hint' => $randHint,
        'need' => 'PHP 4+',
        'seedable' => true,
        'kind' => 'PRNG'
    );
    $types[] = array(
        'id' => 'mt_rand',
        'label' => 'mt_rand()',
        'supported' => function_exists('mt_rand'),
        'hint' => 'Mersenne Twister',
        'need' => 'PHP 4+',
        'seedable' => true,
        'kind' => 'PRNG'
    );
    $types[] = array(
        'id' => 'random_int',
        'label' => 'random_int()',
        'supported' => function_exists('random_int'),
        'hint' => 'CSPRNG integer',
        'need' => 'PHP 7.0+',
        'seedable' => false,
        'kind' => 'CSPRNG'
    );
    $types[] = array(
        'id' => 'random_bytes',
        'label' => 'random_bytes()',
        'supported' => function_exists('random_bytes'),
        'hint' => 'CSPRNG bytes',
        'need' => 'PHP 7.0+',
        'seedable' => false,
        'kind' => 'CSPRNG'
    );
    $types[] = array(
        'id' => 'lcg_value',
        'label' => 'lcg_value()',
        'supported' => function_exists('lcg_value'),
        'hint' => $lcgHint,
        'need' => 'PHP 4+',
        'seedable' => false,
        'kind' => 'LCG'
    );
    $types[] = array(
        'id' => 'randomizer',
        'label' => 'Random\\Randomizer',
        'supported' => class_exists('Random\\Randomizer'),
        'hint' => 'OOP random API',
        'need' => 'PHP 8.2+',
        'seedable' => false,
        'kind' => 'CSPRNG'
    );
    $types[] = array(
        'id' => 'weak_lcg',
        'label' => 'weak LCG low bits',
        'supported' => true,
        'hint' => 'reference bad generator',
        'need' => 'always',
        'seedable' => true,
        'kind' => 'weak'
    );

    return ($types);
}

/**
 * Reseeds a generator when the API allows it.
 *
 * @param string $id
 * @param int $seed
 *
 * @return void
 */
function seedPhpRandType($id, $seed) {
    if ($id == 'rand') {
        srand($seed);
    }

    if ($id == 'mt_rand') {
        mt_srand($seed);
    }

    if ($id == 'weak_lcg') {
        $GLOBALS['phpRandWeak'] = $seed;
    }
}

/**
 * Returns next 0..255 sample from the selected generator.
 *
 * @param string $id
 *
 * @return int
 */
function nextPhpRandByte($id) {
    if ($id == 'rand') {
        return (rand(0, 255));
    }

    if ($id == 'mt_rand') {
        return (mt_rand(0, 255));
    }

    if ($id == 'random_int') {
        return (random_int(0, 255));
    }

    if ($id == 'random_bytes') {
        $raw = random_bytes(1);
        return (ord($raw));
    }

    if ($id == 'lcg_value') {
        $value = @lcg_value();
        $byte = (int) floor($value * 256);
        if ($byte > 255) {
            $byte = 255;
        }
        if ($byte < 0) {
            $byte = 0;
        }
        return ($byte);
    }

    if ($id == 'randomizer') {
        return ($GLOBALS['phpRandRandomizer']->getInt(0, 255));
    }

    if ($id == 'weak_lcg') {
        $GLOBALS['phpRandWeak'] = (1103515245 * $GLOBALS['phpRandWeak'] + 12345) & 2147483647;
        return ($GLOBALS['phpRandWeak'] & 255);
    }

    return (0);
}

/**
 * Builds an RGB field from consecutive generator samples.
 *
 * @param string $id
 * @param int $size
 *
 * @return array
 */
function buildPhpRandRgbField($id, $size) {
    $field = array();
    for ($y = 0; $y < $size; $y++) {
        $field[$y] = array();
        for ($x = 0; $x < $size; $x++) {
            $field[$y][$x] = array(
                nextPhpRandByte($id),
                nextPhpRandByte($id),
                nextPhpRandByte($id)
            );
        }
    }
    return ($field);
}

/**
 * Builds a grayscale field from generator samples.
 *
 * @param string $id
 * @param int $size
 *
 * @return array
 */
function buildPhpRandGrayField($id, $size) {
    $field = array();
    for ($y = 0; $y < $size; $y++) {
        $field[$y] = array();
        for ($x = 0; $x < $size; $x++) {
            $field[$y][$x] = nextPhpRandByte($id);
        }
    }
    return ($field);
}

/**
 * Draws a 1px rectangle frame.
 *
 * @param PixelCraft $pixelCraft
 * @param int $x
 * @param int $y
 * @param int $w
 * @param int $h
 * @param string $colorName
 *
 * @return void
 */
function drawPhpRandFrame($pixelCraft, $x, $y, $w, $h, $colorName) {
    $pixelCraft->drawLine($x, $y, $x + $w, $y, $colorName);
    $pixelCraft->drawLine($x + $w, $y, $x + $w, $y + $h, $colorName);
    $pixelCraft->drawLine($x + $w, $y + $h, $x, $y + $h, $colorName);
    $pixelCraft->drawLine($x, $y + $h, $x, $y, $colorName);
}

/**
 * Draws an RGB field using PixelCraft.
 *
 * @param PixelCraft $pixelCraft
 * @param array $field
 * @param int $dstX
 * @param int $dstY
 * @param string $prefix
 *
 * @return void
 */
function drawPhpRandRgbField($pixelCraft, $field, $dstX, $dstY, $prefix) {
    $size = count($field);
    for ($y = 0; $y < $size; $y++) {
        for ($x = 0; $x < $size; $x++) {
            $r = $field[$y][$x][0];
            $g = $field[$y][$x][1];
            $b = $field[$y][$x][2];
            $colorName = $prefix . $r . '_' . $g . '_' . $b;
            $pixelCraft->addColor($colorName, $r, $g, $b);
            $pixelCraft->drawPixel($dstX + $x, $dstY + $y, $colorName);
        }
    }
}

/**
 * Draws a grayscale field using a shared 0..255 palette.
 *
 * @param PixelCraft $pixelCraft
 * @param array $field
 * @param int $dstX
 * @param int $dstY
 *
 * @return void
 */
function drawPhpRandGrayField($pixelCraft, $field, $dstX, $dstY) {
    $size = count($field);
    for ($y = 0; $y < $size; $y++) {
        for ($x = 0; $x < $size; $x++) {
            $pixelCraft->drawPixel($dstX + $x, $dstY + $y, 'gray_' . $field[$y][$x]);
        }
    }
}

$randTypes = detectPhpRandTypes();
$supportedCount = 0;
$unavailableLabels = array();
foreach ($randTypes as $randType) {
    if ($randType['id'] == 'weak_lcg') {
        continue;
    }
    if ($randType['supported']) {
        $supportedCount++;
    } else {
        $unavailableLabels[] = $randType['label'] . ' (' . $randType['need'] . ')';
    }
}

$GLOBALS['phpRandRandomizer'] = null;
$GLOBALS['phpRandWeak'] = 1;
if (class_exists('Random\\Randomizer')) {
    $randomizerClass = 'Random\\Randomizer';
    $GLOBALS['phpRandRandomizer'] = new $randomizerClass();
}

$cols = 4;
$rows = 2;
$padding = 28;
$gap = 18;
$cardPad = 16;
$rgbSize = 240;
$miniSize = 80;
$cardW = 430;
$cardH = 470;
$titleH = 126;
$footerH = 58;
$seed = 12345;

$canvasW = ($padding * 2) + ($cols * $cardW) + (($cols - 1) * $gap);
$canvasH = $titleH + ($rows * $cardH) + (($rows - 1) * $gap) + $footerH;

$pixelCraft->createImage($canvasW, $canvasH);
$pixelCraft->fill('white');
$pixelCraft->addColor('card', 248, 249, 251);
$pixelCraft->addColor('border', 180, 186, 194);
$pixelCraft->addColor('muted', 96, 102, 110);
$pixelCraft->addColor('na', 232, 234, 237);
$pixelCraft->addColor('ok', 36, 122, 72);
$pixelCraft->addColor('bad', 160, 64, 64);
$pixelCraft->addColor('warn', 168, 92, 24);

for ($i = 0; $i < 256; $i++) {
    $pixelCraft->addColor('gray_' . $i, $i, $i, $i);
}

$pixelCraft->setFontSize(30);
$pixelCraft->drawText($padding, 42, 'PHP random generators: quality and reproducibility', 'black');
$pixelCraft->setFontSize(15);
$subtitle = 'PHP ' . PHP_VERSION . '   |   ' . $supportedCount . ' of 6 APIs available   |   getrandmax=' . getrandmax();
$pixelCraft->drawText($padding, 72, $subtitle, 'muted');
$pixelCraft->drawText($padding, 96, 'RGB uses 3 consecutive samples: noise = healthy, stripes/bands = weak.', 'muted');
$pixelCraft->drawText($padding, 118, 'Same seed twice: identical XOR black = seedable PRNG, noisy XOR = not seedable.', 'muted');

foreach ($randTypes as $index => $randType) {
    $col = $index % $cols;
    $row = (int) floor($index / $cols);
    $cardX = $padding + ($col * ($cardW + $gap));
    $cardY = $titleH + ($row * ($cardH + $gap));

    $pixelCraft->drawRectangle($cardX, $cardY, $cardX + $cardW, $cardY + $cardH, 'card');
    drawPhpRandFrame($pixelCraft, $cardX, $cardY, $cardW, $cardH, 'border');

    $pixelCraft->setFontSize(18);
    $pixelCraft->drawText($cardX + $cardPad, $cardY + 30, $randType['label'], 'black');

    $pixelCraft->setFontSize(13);
    if ($randType['supported']) {
        $statusColor = 'ok';
        $statusText = $randType['kind'];
        if ($randType['kind'] == 'weak') {
            $statusColor = 'warn';
        }
        $pixelCraft->drawText($cardX + $cardW - 92, $cardY + 28, $statusText, $statusColor);
        $pixelCraft->drawText($cardX + $cardPad, $cardY + 52, $randType['hint'], 'muted');
    } else {
        $pixelCraft->drawText($cardX + $cardW - 52, $cardY + 28, 'n/a', 'bad');
        $pixelCraft->drawText($cardX + $cardPad, $cardY + 52, 'requires ' . $randType['need'], 'muted');
    }

    $rgbX = $cardX + $cardPad;
    $rgbY = $cardY + 66;
    $miniY = $rgbY + $rgbSize + 28;
    $miniGap = 16;
    $miniAX = $cardX + $cardPad;
    $miniBX = $miniAX + $miniSize + $miniGap;
    $miniXX = $miniBX + $miniSize + $miniGap;

    if (!$randType['supported']) {
        $pixelCraft->drawRectangle($rgbX, $rgbY, $rgbX + $rgbSize, $rgbY + $rgbSize, 'na');
        drawPhpRandFrame($pixelCraft, $rgbX, $rgbY, $rgbSize, $rgbSize, 'border');
        $pixelCraft->drawRectangle($miniAX, $miniY, $miniAX + $miniSize, $miniY + $miniSize, 'na');
        $pixelCraft->drawRectangle($miniBX, $miniY, $miniBX + $miniSize, $miniY + $miniSize, 'na');
        $pixelCraft->drawRectangle($miniXX, $miniY, $miniXX + $miniSize, $miniY + $miniSize, 'na');
        drawPhpRandFrame($pixelCraft, $miniAX, $miniY, $miniSize, $miniSize, 'border');
        drawPhpRandFrame($pixelCraft, $miniBX, $miniY, $miniSize, $miniSize, 'border');
        drawPhpRandFrame($pixelCraft, $miniXX, $miniY, $miniSize, $miniSize, 'border');
        $pixelCraft->setFontSize(12);
        $pixelCraft->drawText($rgbX + 78, $rgbY + 126, 'no samples', 'muted');
        $pixelCraft->drawText($rgbX, $rgbY + $rgbSize + 18, 'RGB triples', 'muted');
        $pixelCraft->drawText($miniAX, $miniY + $miniSize + 16, 'run A', 'muted');
        $pixelCraft->drawText($miniBX, $miniY + $miniSize + 16, 'run B', 'muted');
        $pixelCraft->drawText($miniXX, $miniY + $miniSize + 16, 'A xor B', 'muted');
        continue;
    }

    seedPhpRandType($randType['id'], $seed);
    $rgbField = buildPhpRandRgbField($randType['id'], $rgbSize);
    drawPhpRandRgbField($pixelCraft, $rgbField, $rgbX, $rgbY, 'rgb_' . $randType['id'] . '_');
    drawPhpRandFrame($pixelCraft, $rgbX, $rgbY, $rgbSize, $rgbSize, 'border');

    seedPhpRandType($randType['id'], $seed);
    $fieldA = buildPhpRandGrayField($randType['id'], $miniSize);
    seedPhpRandType($randType['id'], $seed);
    $fieldB = buildPhpRandGrayField($randType['id'], $miniSize);

    $same = 0;
    $total = $miniSize * $miniSize;
    $xorField = array();
    for ($y = 0; $y < $miniSize; $y++) {
        $xorField[$y] = array();
        for ($x = 0; $x < $miniSize; $x++) {
            if ($fieldA[$y][$x] == $fieldB[$y][$x]) {
                $same++;
                $xorField[$y][$x] = 0;
            } else {
                $xorField[$y][$x] = 255;
            }
        }
    }
    $matchPct = round(($same * 100) / $total, 1);

    drawPhpRandGrayField($pixelCraft, $fieldA, $miniAX, $miniY);
    drawPhpRandGrayField($pixelCraft, $fieldB, $miniBX, $miniY);
    drawPhpRandGrayField($pixelCraft, $xorField, $miniXX, $miniY);
    drawPhpRandFrame($pixelCraft, $miniAX, $miniY, $miniSize, $miniSize, 'border');
    drawPhpRandFrame($pixelCraft, $miniBX, $miniY, $miniSize, $miniSize, 'border');
    drawPhpRandFrame($pixelCraft, $miniXX, $miniY, $miniSize, $miniSize, 'border');

    $pixelCraft->setFontSize(12);
    $pixelCraft->drawText($rgbX, $rgbY + $rgbSize + 18, 'RGB triples', 'muted');
    $pixelCraft->drawText($miniAX, $miniY + $miniSize + 16, 'run A', 'muted');
    $pixelCraft->drawText($miniBX, $miniY + $miniSize + 16, 'run B', 'muted');
    $pixelCraft->drawText($miniXX, $miniY + $miniSize + 16, 'A xor B', 'muted');

    $matchColor = 'bad';
    $matchText = 'match ' . $matchPct . '%   different output';
    if ($matchPct >= 99.9) {
        $matchColor = 'ok';
        $matchText = 'match ' . $matchPct . '%   same seed repeats';
    }
    $pixelCraft->setFontSize(13);
    $pixelCraft->drawText($miniAX, $miniY + $miniSize + 38, $matchText, $matchColor);
}

$pixelCraft->setFontSize(14);
$footer = 'Unavailable: none';
if (!empty($unavailableLabels)) {
    $footer = 'Unavailable: ' . implode(', ', $unavailableLabels);
}
$pixelCraft->drawText($padding, $canvasH - 22, $footer, 'muted');

$pixelCraft->renderImage('png');
