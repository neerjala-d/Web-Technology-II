<?php
// Defining PI as a constant
define("PI", 3.14159);

// Radius of the circle
$radius = 7;

// Calculating area: Area = PI * r^2
$area = PI * ($radius * $radius);

echo "Radius of the circle: " . $radius . "<br>";
echo "Calculated Area: " . number_format($area, 2);
?>