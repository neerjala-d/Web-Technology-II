<?php
function getValueAtIndex($arr, $index) {
    if (isset($arr[$index])) {
        return $arr[$index];
    }
    return "Index not found";
}

$colors = array("Red", "Green", "Blue", "Yellow");
echo "Value at index 2: " . getValueAtIndex($colors, 2);
?>