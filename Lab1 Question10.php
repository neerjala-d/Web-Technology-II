<?php
function recursiveStrLen($str) {
    if ($str === "") {
        return 0;
    }
    return 1 + recursiveStrLen(substr($str, 1));
}

$text = "WebTechnology";
echo "Length of '$text' is: " . recursiveStrLen($text);
?>