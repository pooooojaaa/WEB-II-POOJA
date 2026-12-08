<?php
$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM marks";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Mark Sheet</title>
</head>
<body>

<h2 align="center">Student Mark Sheet</h2>

<?php
while ($row = mysqli_fetch_assoc($result)) {

    $total = $row['subject1'] + $row['subject2']
           + $row['subject3'];

    $percentage = ($total / 300) * 100;

    if ($percentage >= 80) {
        $grade = "A";
    } elseif ($percentage >= 60) {
        $grade = "B";
    } elseif ($percentage >= 40) {
        $grade = "C";
    } else {
        $grade = "F";
    }
?>

<table border="1" cellpadding="10" align="center">
    <tr>
        <th colspan="2">Student Details</th>
    </tr>
    <tr>
        <td>Roll Number</td>
        <td><?php echo $row['roll_no']; ?></td>
    </tr>
    <tr>
        <td>Name</td>
        <td><?php echo $row['name']; ?></td>
    </tr>
    <tr>
        <th>Subject</th>
        <th>Marks</th>
    </tr>
    <tr>
        <td>Subject 1</td>
        <td><?php echo $row['subject1']; ?></td>
    </tr>
    <tr>
        <td>Subject 2</td>
        <td><?php echo $row['subject2']; ?></td>
    </tr>
    <tr>
        <td>Subject 3</td>
        <td><?php echo $row['subject3']; ?></td>
    </tr>
    <tr>
        <td>Total Marks</td>
        <td><?php echo $total; ?> / 300</td>
    </tr>
    <tr>
        <td>Percentage</td>
        <td><?php echo number_format($percentage, 2); ?>%</td>
    </tr>
    <tr>
        <td>Grade</td>
        <td><?php echo $grade; ?></td>
    </tr>
</table>
<br><br>

<?php
}
mysqli_close($conn);
?>

</body>
</html>