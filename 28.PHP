
<!DOCTYPE html>
<html>
<head>
    <title>String Processing</title>
</head>
<body>

<h2>String Processing</h2>

<form method="POST">
    Name:
    <input type="text" name="name" required><br><br>

    Email:
    <input type="email" name="email" required><br><br>

    Sentence:
    <input type="text" name="sentence" required><br><br>

    <input type="submit" name="submit" value="Process">
</form>

<?php
if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $sentence = $_POST['sentence'];

    $newname = ucwords(strtolower(trim($name)));
    $newemail = strtolower(trim($email));
    $sentence = trim($sentence);

    $clean = strtolower(
        preg_replace('/[^a-z0-9]/i', '', $sentence)
    );

    echo "<h3>Results</h3>";

    echo "Original Name: $name <br>";
    echo "Processed Name: $newname <br>";

    echo "Original Email: $email <br>";
    echo "Processed Email: $newemail <br>";

    echo "Sentence: $sentence <br>";
    echo "Word Count: " . str_word_count($sentence) . "<br>";

    if ($clean == strrev($clean))
        echo "Palindrome: Yes";
    else
        echo "Palindrome: No";
}
?>

</body>
</html>
