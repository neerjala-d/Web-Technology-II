<?php
function repeatFirstTwo($str) {
    if (strlen($str) < 2) {
        return $str;
    }
    $sub = substr($str, 0, 2);
    return str_repeat($sub, 4);
}

echo repeatFirstTwo("PHP") . "<br>";
echo repeatFirstTwo("A");
?>