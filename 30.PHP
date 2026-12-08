<?php

$marks = [75, 80, 65, 90, 55, 88, 70, 95, 60, 85];

$total = array_sum($marks);
$average = $total / count($marks);
$highest = max($marks);
$lowest = min($marks);
$count = count($marks);

echo "Total Marks: $total <br>";
echo "Average Marks: $average <br>";
echo "Highest Marks: $highest <br>";
echo "Lowest Marks: $lowest <br>";
echo "Number of Students: $count <br>";

// Ascending Order
sort($marks);
echo "Ascending Order: ";
print_r($marks);

echo "<br>";

// Descending Order
rsort($marks);
echo "Descending Order: ";
print_r($marks);

?>