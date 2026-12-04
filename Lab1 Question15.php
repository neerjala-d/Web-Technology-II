<?php
function sumOrTriple($num1, $num2) {
    if ($num1 === $num2) {
        return 3 * ($num1 + $num2);
    }
    return $num1 + $num2;
}

echo sumOrTriple(5, 5) . "<br>"; 
echo sumOrTriple(4, 6);         
?>