
<!DOCTYPE html>
<html>
<head>
    <title>String Operations</title>
</head>
<body>

<h2>String Operations</h2>

<form method="POST">
    First String:
    <input type="text" name="str1" required><br><br>

    Second String:
    <input type="text" name="str2" required><br><br>

    Search Substring:
    <input type="text" name="search" required><br><br>

    Email:
    <input type="email" name="email" required><br><br>

    <input type="submit" name="submit" value="Submit">
</form>

<?php
if (isset($_POST['submit'])) {

    $str1 = $_POST['str1'];
    $str2 = $_POST['str2'];
    $search = $_POST['search'];
    $email = $_POST['email'];

    echo "<h3>Results</h3>";

    if (strcmp($str1, $str2) == 0)
        echo "Strings are equal.<br>";
    else
        echo "Strings are not equal.<br>";

    $pos = strpos($str1, $search);
    echo "Search Position: " .
        ($pos !== false ? $pos : "Not found") . "<br>";

    echo "Substring: " . substr($str1, 0, 5) . "<br>";

    $parts = explode("@", $email);

    echo "Username: " . $parts[0] . "<br>";
    echo "Domain: " . $parts[1];
}
?>

</body>
</html>
