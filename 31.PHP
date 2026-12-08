<?php

$classA = ["Ram", "Sita", "Hari", "Gita"];
$classB = ["Sita", "Hari", "Rita", "Mohan"];

// Merge both arrays
$merged = array_merge($classA, $classB);

// Find common students
$common = array_intersect($classA, $classB);

// Find students only in Class A
$onlyA = array_diff($classA, $classB);

echo "Class A Students: ";
print_r($classA);

echo "<br><br>Class B Students: ";
print_r($classB);

echo "<br><br>Merged Students: ";
print_r($merged);

echo "<br><br>Common Students: ";
print_r($common);

echo "<br><br>Students Only in Class A: ";
print_r($onlyA);

?>