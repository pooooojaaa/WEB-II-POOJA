<?php

// Creating variables of different data types
$name = "Pooja";
$age = 20;
$height = 5.2;
$isStudent = true;
$subjects = array("PHP", "Java", "DBMS");
$address = NULL;

// Displaying values using echo and print
echo "Name: " . $name . "<br>";
print "Age: " . $age . "<br>";

// Displaying array contents
echo "<br>Array Contents:<br>";
print_r($subjects);

echo "<br><br>Using var_dump():<br>";
var_dump($subjects);

// Checking data types
echo "<br><br>Data Types:<br>";

echo gettype($name) . "<br>";
echo gettype($age) . "<br>";
echo gettype($height) . "<br>";
echo gettype($isStudent) . "<br>";
echo gettype($subjects) . "<br>";
echo gettype($address);

?>