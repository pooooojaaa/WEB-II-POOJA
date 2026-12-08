<?php

$numbers = [10, 20, 30, 40, 50];

echo "Count: " . count($numbers);

echo "<br>Search: ";
echo array_search(30, $numbers);

sort($numbers);
echo "<br>Ascending: ";
print_r($numbers);

rsort($numbers);
echo "<br>Descending: ";
print_r($numbers);

echo "<br>Sum: " . array_sum($numbers);

?>