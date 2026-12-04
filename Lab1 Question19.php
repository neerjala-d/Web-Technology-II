<?php
function wrapFirstThree($str) {
    if (strlen($str) < 3) {
        $front = $str;
    } else {
        $front = substr($str, 0, 3);
    }
    return $front . $str . $front;
}

echo wrapFirstThree("Script") . "<br>";
echo wrapFirstThree("Hi");
?>