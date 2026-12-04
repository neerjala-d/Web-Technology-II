<?php
function areaOfShape($base, $height, $shape) {
    if (strtolower($shape) === "triangle") {
        return 0.5 * $base * $height;
    } elseif (strtolower($shape) === "parallelogram") {
        return $base * $height;
    } else {
        return "Invalid shape";
    }
}

echo "Triangle Area: " . areaOfShape(10, 5, "triangle") . "<br>";
echo "Parallelogram Area: " . areaOfShape(10, 5, "parallelogram");
?>