
<?php
$students = array(
    "Ram" => 75,
    "Sita" => 90,
    "Hari" => 65,
    "Gita" => 85
);

echo "Student Names: ";
print_r(array_keys($students));

echo "<br>Student Marks: ";
print_r(array_values($students));

echo "<br>Search Student: ";
if(array_key_exists("Sita",$students))
    echo "Student Found";
else
    echo "Student Not Found";

ksort($students);
echo "<br>Name Ascending: ";
print_r($students);

krsort($students);
echo "<br>Name Descending: ";
print_r($students);

asort($students);
echo "<br>Marks Ascending: ";
print_r($students);

arsort($students);
echo "<br>Marks Descending: ";
print_r($students);
?>
