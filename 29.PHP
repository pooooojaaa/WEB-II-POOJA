
<?php

$students = array(
    "Ram", "Sita", "Hari", "Gita", "Shyam",
    "Rita", "Mohan", "Nita", "Ram", "Kiran"
);

echo "Original Array:<br>";
print_r($students);

echo "<br><br>Total Students: " . count($students);

echo "<br><br>Search Ram: ";
echo in_array("Ram", $students) ? "Found" : "Not Found";

sort($students);
echo "<br><br>Ascending Order:<br>";
print_r($students);

rsort($students);
echo "<br><br>Descending Order:<br>";
print_r($students);

$reverse = array_reverse($students);
echo "<br><br>Reversed Array:<br>";
print_r($reverse);

array_push($students, "Anil");
echo "<br><br>After Adding:<br>";
print_r($students);

array_pop($students);
echo "<br><br>After Removing Last Element:<br>";
print_r($students);

$unique = array_unique($students);
echo "<br><br>After Removing Duplicates:<br>";
print_r($unique);

?>
