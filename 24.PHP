<?php
$student = [
    "name" => "Ram",
    "roll" => 101,
    "marks" => [
        "English" => 80,
        "PHP" => 75,
        "Java" => 85
    ]
];

$total = array_sum($student['marks']);
$percentage = $total / 3;
?>

<h3>Student Mark Sheet</h3>

Name: <?php echo $student['name']; ?><br>
Roll No: <?php echo $student['roll']; ?><br><br>

<table border="1">
<tr>
    <th>Subject</th>
    <th>Marks</th>
</tr>

<?php
foreach ($student['marks'] as $subject => $mark) {
    echo "<tr>";
    echo "<td>$subject</td>";
    echo "<td>$mark</td>";
    echo "</tr>";
}
?>

<tr>
    <td>Total</td>
    <td><?php echo $total; ?></td>
</tr>

<tr>
    <td>Percentage</td>
    <td><?php echo $percentage . "%"; ?></td>
</tr>
</table>
?>