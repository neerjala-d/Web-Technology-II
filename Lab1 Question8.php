<?php
function sameLength($str1, $str2) {
    return strlen($str1) === strlen($str2);
}

var_dump(sameLength("BIM", "PHP")); 
echo "<br>";
var_dump(sameLength("Hello", "World!")); 
?>