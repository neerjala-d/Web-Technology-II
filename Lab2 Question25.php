<?php
$numbers = array(45, 12, 89, 33, 7);
$cities = array("Kathmandu", "Pokhara", "Lalitpur", "Biratnagar");

echo "Total numbers: " . count($numbers) . "<br>";

$searchItem = "Pokhara";
if (in_array($searchItem, $cities)) {
    echo "'$searchItem' found at index: " . array_search($searchItem, $cities) . "<br>";
}

echo "Original numbers: " . implode(", ", $numbers) . "<br>";
sort($numbers);
echo "Sorted (Ascending): " . implode(", ", $numbers) . "<br>";

rsort($numbers);
echo "Sorted (Descending): " . implode(", ", $numbers) . "<br>";

array_push($cities, "Dharan");
echo "After array_push ('Dharan'): " . implode(", ", $cities) . "<br>";

$removedItem = array_pop($cities);
echo "Popped element: $removedItem<br>";

$moreCities = array("Bhaktapur", "Butwal");
$merged = array_merge($cities, $moreCities);
echo "Merged Cities: " . implode(", ", $merged);
?>
