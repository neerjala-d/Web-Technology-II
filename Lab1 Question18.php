<?php
function wrapLastChar($str) {
    if (strlen($str) == 0) {
        return $str;
    }
    $lastChar = substr($str, -1);
    return $lastChar . $str . $lastChar;
}

echo wrapLastChar("BIM") . "<br>";
echo wrapLastChar("Hello");
?>