
<!DOCTYPE html>
<html>
<head>
    <title>String Functions</title>
</head>
<body>

<h2>String Functions in PHP</h2>

<form method="POST">
    Enter Sentence:
    <input type="text" name="sentence" required><br><br>

    Search Word:
    <input type="text" name="search" required><br><br>

    Replace With:
    <input type="text" name="replace" required><br><br>

    <input type="submit" name="submit" value="Process">
</form>

<?php
if (isset($_POST['submit'])) {

    $str = $_POST['sentence'];
    $search = $_POST['search'];
    $replace = $_POST['replace'];

    echo "<h3>Results</h3>";

    echo "Characters: " . strlen($str) . "<br>";
    echo "Words: " . str_word_count($str) . "<br>";
    echo "Uppercase: " . strtoupper($str) . "<br>";
    echo "Lowercase: " . strtolower($str) . "<br>";
    echo "Reverse: " . strrev($str) . "<br>";
    echo "Trimmed: " . trim($str) . "<br>";

    $pos = strpos($str, $search);
    echo "Position: " . ($pos !== false ? $pos : "Not found") . "<br>";

    echo "Replaced: " . str_replace($search, $replace, $str);
}
?>

</body>
</html>
