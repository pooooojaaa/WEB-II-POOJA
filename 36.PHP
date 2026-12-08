
<!DOCTYPE html>
<html>
<head>
    <title>String and Array Functions</title>
</head>
<body>

<h2>String and Student Operations</h2>

<form method="POST">

    Sentence:
    <input type="text" name="sentence" required><br><br>

    Search Word:
    <input type="text" name="search" required><br><br>

    Replace Word:
    <input type="text" name="replace" required><br><br>

    Student Name:
    <input type="text" name="name" required><br><br>

    Marks:
    <input type="number" name="marks[]" min="0" max="100" required>
    <input type="number" name="marks[]" min="0" max="100" required>
    <input type="number" name="marks[]" min="0" max="100" required><br><br>

    <input type="submit" name="submit" value="Process">

</form>

<?php

if (isset($_POST['submit'])) {

    // String Operations
    $str = trim($_POST['sentence']);
    $search = $_POST['search'];
    $replace = $_POST['replace'];

    echo "<h3>String Results</h3>";

    echo "Characters: " . strlen($str) . "<br>";
    echo "Words: " . str_word_count($str) . "<br>";
    echo "Uppercase: " . strtoupper($str) . "<br>";
    echo "Lowercase: " . strtolower($str) . "<br>";
    echo "Reverse: " . strrev($str) . "<br>";

    $pos = strpos($str, $search);

    echo "Search Position: ";
    echo ($pos !== false) ? $pos : "Not Found";

    echo "<br>Replacement: ";
    echo str_replace($search, $replace, $str);

    // Array Operations
    $marks = array_map('intval', $_POST['marks']);

    echo "<h3>Student Results</h3>";

    echo "Student Name: " .
        htmlspecialchars($_POST['name']) . "<br>";

    echo "Original Marks: ";
    print_r($marks);

    echo "<br>Total Marks: " . array_sum($marks);

    echo "<br>Average Marks: " .
        array_sum($marks) / count($marks);

    echo "<br>Highest Marks: " . max($marks);
    echo "<br>Lowest Marks: " . min($marks);
    echo "<br>Number of Subjects: " . count($marks);

    sort($marks);

    echo "<br>Ascending Order: ";
    print_r($marks);

    rsort($marks);

    echo "<br>Descending Order: ";
    print_r($marks);

    array_push($marks, 85);

    echo "<br>After Adding Marks: ";
    print_r($marks);

    array_pop($marks);

    echo "<br>After Removing Last Mark: ";
    print_r($marks);
}

?>

</body>
</html>
