<!DOCTYPE html>
<html>
<body>

<form method="post">
Wins: <input type="number" name="wins" min="0"><br>
Draws: <input type="number" name="draws" min="0"><br>
Losses: <input type="number" name="losses" min="0"><br>
<input type="submit" name="submit" value="Calculate">
</form>

<?php
if (isset($_POST['submit'])) {

    $w = $_POST['wins'];
    $d = $_POST['draws'];
    $l = $_POST['losses'];

    if ($w < 0 || $d < 0 || $l < 0) {
        echo "Negative values are not allowed.";
    } else {
        $games = $w + $d + $l;
        $points = ($w * 3) + $d;

        echo "Total Games: " . $games . "<br>";
        echo "Total Points: " . $points;
    }
}
?>

</body>
</html>