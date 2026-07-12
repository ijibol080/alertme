<?php

$outputDir = __DIR__.'/../public/markers';

if (! is_dir($outputDir)) {
    mkdir($outputDir, 0777, true);
}

$markers = [
    'accident' => ['#dc2626', 'car'],
    'building' => ['#7c3aed', 'building'],
    'building_crack' => ['#7c3aed', 'crack'],
    'chemical' => ['#0891b2', 'flask'],
    'collapse' => ['#9333ea', 'rubble'],
    'construction' => ['#f59e0b', 'cone'],
    'electrical' => ['#eab308', 'bolt'],
    'environment' => ['#16a34a', 'leaf'],
    'fallen_tree' => ['#15803d', 'tree'],
    'fire' => ['#ef4444', 'flame'],
    'flood' => ['#0284c7', 'drop'],
    'hazard' => ['#f59e0b', 'warning'],
    'haze' => ['#64748b', 'haze'],
    'landslide' => ['#92400e', 'mountain'],
    'pothole' => ['#6b7280', 'hole'],
    'road' => ['#334155', 'road'],
    'road_blocked' => ['#f97316', 'block'],
    'traffic_light' => ['#1d4ed8', 'light'],
];

foreach ($markers as $name => [$color, $symbol]) {
    $image = imagecreatetruecolor(96, 120);
    imagesavealpha($image, true);
    imagefill($image, 0, 0, imagecolorallocatealpha($image, 0, 0, 0, 127));

    $base = hexColor($image, $color);
    $white = imagecolorallocate($image, 255, 255, 255);
    $dark = imagecolorallocate($image, 17, 24, 39);
    $yellow = imagecolorallocate($image, 250, 204, 21);
    $orange = imagecolorallocate($image, 249, 115, 22);
    $blue = imagecolorallocate($image, 14, 165, 233);
    $green = imagecolorallocate($image, 34, 197, 94);

    imagefilledellipse($image, 48, 44, 80, 80, $base);
    imagefilledpolygon($image, [24, 72, 72, 72, 48, 116], $base);
    imagefilledellipse($image, 48, 44, 56, 56, $white);

    drawSymbol($image, $symbol, $dark, $yellow, $orange, $blue, $green);

    imagepng($image, $outputDir.'/'.$name.'.png');
    imagedestroy($image);
}

function hexColor($image, string $hex): int
{
    $hex = ltrim($hex, '#');

    return imagecolorallocate(
        $image,
        hexdec(substr($hex, 0, 2)),
        hexdec(substr($hex, 2, 2)),
        hexdec(substr($hex, 4, 2)),
    );
}

function drawSymbol($image, string $symbol, int $dark, int $yellow, int $orange, int $blue, int $green): void
{
    $white = imagecolorallocate($image, 255, 255, 255);
    $brown = imagecolorallocate($image, 120, 53, 15);
    $cyan = imagecolorallocate($image, 103, 232, 249);

    match ($symbol) {
        'flame' => drawFlame($image, $orange, $yellow),
        'drop' => drawDrop($image, $blue, $cyan),
        'car' => drawCar($image, $dark, $orange, $white),
        'hole' => drawHole($image, $dark),
        'mountain' => drawMountain($image, $brown, $dark),
        'flask' => drawFlask($image, $blue, $cyan),
        'bolt' => imagefilledpolygon($image, [54, 18, 32, 50, 46, 50, 40, 72, 64, 38, 50, 38], $yellow),
        'leaf' => drawLeaf($image, $green, $dark),
        'tree' => drawTree($image, $green, $brown),
        'light' => drawTrafficLight($image, $dark),
        'block' => drawRoadBlock($image, $orange, $white),
        'building' => drawBuilding($image, $dark),
        'crack' => drawCrack($image, $dark, $white),
        'rubble' => drawRubble($image, $dark),
        'cone' => drawCone($image, $orange, $white),
        'road' => drawRoad($image, $dark, $white),
        default => drawWarning($image, $yellow, $dark),
    };
}

function drawFlame($image, int $orange, int $yellow): void
{
    imagefilledpolygon($image, [49, 18, 36, 44, 35, 60, 48, 70, 62, 60, 60, 43], $orange);
    imagefilledpolygon($image, [49, 41, 41, 56, 48, 66, 56, 56], $yellow);
}

function drawDrop($image, int $blue, int $cyan): void
{
    imagefilledpolygon($image, [48, 18, 35, 43, 36, 60, 48, 70, 60, 60, 61, 43], $blue);
    imagefilledellipse($image, 48, 50, 26, 34, $blue);
    imagefilledellipse($image, 42, 45, 8, 13, $cyan);
}

function drawCar($image, int $dark, int $orange, int $white): void
{
    imagefilledrectangle($image, 28, 45, 68, 58, $dark);
    imagefilledpolygon($image, [35, 31, 58, 31, 68, 45, 27, 45], $orange);
    imagefilledrectangle($image, 39, 35, 55, 42, $white);
    imagefilledellipse($image, 37, 60, 10, 10, $dark);
    imagefilledellipse($image, 59, 60, 10, 10, $dark);
}

function drawHole($image, int $dark): void
{
    imagefilledellipse($image, 48, 52, 48, 23, $dark);
}

function drawMountain($image, int $brown, int $dark): void
{
    imagefilledpolygon($image, [22, 68, 43, 29, 55, 48, 63, 37, 75, 68], $brown);
    imagefilledellipse($image, 58, 57, 8, 8, $dark);
    imagefilledellipse($image, 42, 62, 7, 7, $dark);
}

function drawFlask($image, int $blue, int $cyan): void
{
    imagefilledrectangle($image, 41, 22, 55, 32, $blue);
    imagefilledpolygon($image, [41, 32, 28, 65, 68, 65, 55, 32], $blue);
    imagefilledrectangle($image, 34, 53, 62, 63, $cyan);
}

function drawLeaf($image, int $green, int $dark): void
{
    imagefilledellipse($image, 48, 42, 46, 25, $green);
    imageline($image, 31, 56, 66, 31, $dark);
}

function drawTree($image, int $green, int $brown): void
{
    imagesetthickness($image, 7);
    imageline($image, 31, 62, 65, 34, $brown);
    imagefilledellipse($image, 61, 31, 25, 22, $green);
    imagefilledellipse($image, 35, 49, 25, 22, $green);
}

function drawTrafficLight($image, int $dark): void
{
    imagefilledrectangle($image, 37, 20, 59, 68, $dark);
    imagefilledellipse($image, 48, 31, 11, 11, imagecolorallocate($image, 239, 68, 68));
    imagefilledellipse($image, 48, 44, 11, 11, imagecolorallocate($image, 250, 204, 21));
    imagefilledellipse($image, 48, 57, 11, 11, imagecolorallocate($image, 34, 197, 94));
}

function drawRoadBlock($image, int $orange, int $white): void
{
    imagefilledrectangle($image, 24, 38, 72, 54, $orange);
    imagesetthickness($image, 5);
    imageline($image, 30, 54, 48, 38, $white);
    imageline($image, 50, 54, 68, 38, $white);
}

function drawBuilding($image, int $dark): void
{
    imagefilledrectangle($image, 32, 22, 64, 68, $dark);
    $light = imagecolorallocate($image, 196, 181, 253);
    foreach ([38, 51] as $x) {
        foreach ([30, 43] as $y) {
            imagefilledrectangle($image, $x, $y, $x + 7, $y + 7, $light);
        }
    }
}

function drawCrack($image, int $dark, int $white): void
{
    drawBuilding($image, $dark);
    imagefilledpolygon($image, [48, 22, 56, 36, 50, 40, 58, 66, 43, 43, 50, 36, 42, 22], $white);
}

function drawRubble($image, int $dark): void
{
    imagefilledrectangle($image, 26, 61, 70, 69, $dark);
    imagefilledpolygon($image, [31, 57, 43, 45, 52, 54, 63, 38, 70, 61, 31, 61], $dark);
}

function drawCone($image, int $orange, int $white): void
{
    imagefilledpolygon($image, [48, 22, 31, 67, 65, 67], $orange);
    imagefilledrectangle($image, 37, 47, 59, 53, $white);
    imagefilledrectangle($image, 26, 67, 70, 73, $orange);
}

function drawRoad($image, int $dark, int $white): void
{
    imagefilledpolygon($image, [40, 68, 56, 68, 52, 20, 44, 20], $dark);
    imagesetthickness($image, 3);
    imageline($image, 48, 27, 48, 62, $white);
}

function drawWarning($image, int $yellow, int $dark): void
{
    imagefilledpolygon($image, [48, 20, 24, 64, 72, 64], $yellow);
    imagefilledrectangle($image, 45, 35, 51, 52, $dark);
    imagefilledellipse($image, 48, 58, 6, 6, $dark);
}
