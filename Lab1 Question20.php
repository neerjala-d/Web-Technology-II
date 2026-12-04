<?php
function findLargest($a, $b, $c) {
    if ($a >= $b && $a >= $c) {
        return $a;
    } elseif ($b >= $a && $b >= $c) {
        return $b;
    } else {
        return $c;
    }
}

echo "Largest of 12, 45, 30 is: " . findLargest(12, 45, 30);
?>