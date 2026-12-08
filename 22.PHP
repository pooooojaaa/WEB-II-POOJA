<!DOCTYPE html>
<html>
<body>

<h3>Simple Interest Calculator</h3>

<form method="post">
    Principal:
    <input type="number" name="p" required><br><br>

    Rate:
    <input type="number" name="r" required><br><br>

    Time:
    <input type="number" name="t" required><br><br>

    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if (isset($_POST['submit'])) {

    $p = $_POST['p'];
    $r = $_POST['r'];
    $t = $_POST['t'];

    $si = ($p * $r * $t) / 100;
    $total = $p + $si;

    echo "Simple Interest = " . $si . "<br>";
    echo "Total Amount = " . $total;
}
?>

</body>
</html>