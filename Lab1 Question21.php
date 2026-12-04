<?php
function lastThreeUpper($str) {
    $len = strlen($str);
    if ($len < 3) {
        return strtoupper($str);
    }
    $front = substr($str, 0, $len - 3);
    $last3 = strtoupper(substr($str, -3));
    return $front . $last3;
}

echo lastThreeUpper("technology") . "<br>";
echo lastThreeUpper("hi");
?>