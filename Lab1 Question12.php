<?php
function findStringIndex($arr, $str) {
    $index = array_search($str, $arr);
    return $index !== false ? $index : -1;
}

$fruits = array("apple", "banana", "mango", "orange");
echo "Index of 'mango': " . findStringIndex($fruits, "mango");
?>