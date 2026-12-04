<?php
function carsRequired($people) {
    return ceil($people / 4);
}

$people = 11;
echo "Minimum cars required for $people passengers: " . carsRequired($people);
?>