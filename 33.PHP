
<?php

$students = array(
    "Ram", "Sita", "Hari", "Gita", "Mohan",
    "Rita", "Shyam", "Nita", "Kiran", "Anil"
);

echo "Original Array:<br>";
print_r($students);

$slice = array_slice($students, 2, 4);

echo "<br><br>Selected Students:<br>";
print_r($slice);

array_splice($students, 2, 2);

echo "<br><br>After Removing Elements:<br>";
print_r($students);

array_splice($students, 1, 2, array("Amit", "Sumit"));

echo "<br><br>After Replacing Elements:<br>";
print_r($students);

?>
