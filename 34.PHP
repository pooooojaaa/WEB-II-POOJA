<?php
if (isset($_POST['submit'])) {

    $sentence = strtolower(trim($_POST['sentence']));

    $words = preg_split('/\s+/', $sentence);

    $frequency = array_count_values($words);

    echo "Total Words: " . count($words);

    echo "<h3>Word Frequency</h3>";

    foreach ($frequency as $word => $count) {
        echo $word . " : " . $count . "<br>";
    }
}
?>

<form method="post">
    Enter Sentence:
    <input type="text" name="sentence" required>
    <input type="submit" name="submit" value="Count">
</form>