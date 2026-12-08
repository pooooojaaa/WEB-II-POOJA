<!DOCTYPE html>
<html>
<body>

<h3>Income Tax Calculator</h3>

<form method="post">
    Annual Income:
    <input type="number" name="income" min="0" required>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if (isset($_POST['submit'])) {

    $income = $_POST['income'];

    if ($income < 0) {
        echo "Invalid income";
    } else {

        $slabs = [
            [1000000, 1],
            [500000, 10],
            [1000000, 20],
            [1500000, 27],
            [INF, 29]
        ];

        $remaining = $income;
        $total_tax = 0;

        echo "<h3>Tax Details</h3>";

        foreach ($slabs as $slab) {

            if ($remaining <= 0) break;

            $amount = min($remaining, $slab[0]);
            $tax = $amount * $slab[1] / 100;

            echo "Tax at " . $slab[1] . "% = Rs. " . $tax . "<br>";

            $total_tax += $tax;
            $remaining -= $amount;
        }

        $net = $income - $total_tax;

        echo "<br>Total Income: Rs. $income";
        echo "<br>Total Tax: Rs. $total_tax";
        echo "<br>Net Income: Rs. $net";
    }
}
?>

</body>
</html>