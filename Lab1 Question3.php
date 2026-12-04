<?php
// Function to convert minutes to seconds
function convertMinutesToSeconds($minutes) {
    $seconds = $minutes * 60;
    return $seconds;
}

$inputMinutes = 5;
$totalSeconds = convertMinutesToSeconds($inputMinutes);

echo "$inputMinutes minutes is equal to $totalSeconds seconds.";
?>