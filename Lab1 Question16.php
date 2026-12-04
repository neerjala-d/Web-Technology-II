<?php
function addIf($str) {
    if (substr($str, 0, 2) === "if") {
        return $str;
    }
    return "if " . $str;
}

echo addIf("else condition") . "<br>";
echo addIf("if condition");
?>