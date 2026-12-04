<?php
function ageInDays($years) {
    return $years * 365;
}

$age = 20;
echo "Age $age years is approximately " . ageInDays($age) . " days.";
?>