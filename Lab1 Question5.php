<?php
function triangleArea($base, $height) {
    return 0.5 * $base * $height;
}

$base = 10;
$height = 12;
echo "Area of Triangle: " . triangleArea($base, $height);
?>