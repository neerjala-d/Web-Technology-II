<?php
// 1. Declaring variables with different data types
$name = "Nargisala";          // String
$age = 20;                    // Integer
$gpa = 3.85;                  // Float / Double
$isStudent = true;            // Boolean
$hobbies = array("Reading", "Coding", "Music"); // Array

// 2. Displaying values using echo and print
echo "<h3>1. Using echo and print:</h3>";
echo "Name: " . $name . "<br>";
print "Age: " . $age . "<br>";

// 3. Displaying array contents using print_r() and var_dump()
echo "<h3>2. Using print_r() and var_dump():</h3>";
echo "Hobbies (print_r): ";
print_r($hobbies);
echo "<br><br>";

echo "Detailed variable info (var_dump):<br>";
var_dump($gpa);
echo "<br>";
var_dump($isStudent);

// 4. Checking data types
echo "<h3>3. Checking Data Types:</h3>";
echo "Data type of \$name: " . gettype($name) . "<br>";
echo "Data type of \$age: " . gettype($age) . "<br>";
?>