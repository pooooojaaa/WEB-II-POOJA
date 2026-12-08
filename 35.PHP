<?php

$students = [
    ["roll"=>1, "name"=>"ram sharma", "course"=>"BIM", "marks"=>80],
    ["roll"=>2, "name"=>"sita thapa", "course"=>"BIM", "marks"=>90],
    ["roll"=>3, "name"=>"hari poudel", "course"=>"BBA", "marks"=>70],
    ["roll"=>4, "name"=>"gita basnet", "course"=>"BIM", "marks"=>85],
    ["roll"=>5, "name"=>"rita adhikari", "course"=>"BBA", "marks"=>75]
];

// Format student names
foreach ($students as &$s) {
    $s['name'] = ucwords($s['name']);
}
unset($s);

// Search student by roll number
$searchRoll = 2;

foreach ($students as $s) {
    if ($s['roll'] == $searchRoll) {
        echo "Student Found: " . $s['name'] . "<br>";
    }
}

// Sort by marks in descending order
usort($students, function($a, $b) {
    return $b['marks'] <=> $a['marks'];
});

// Calculate average marks
$marks = array_column($students, 'marks');
$average = array_sum($marks) / count($marks);

echo "Average Marks: " . $average;
?>

<h2>Student Records</h2>

<table border="1" cellpadding="8">
<tr>
    <th>Roll No.</th>
    <th>Name</th>
    <th>Course</th>
    <th>Marks</th>
</tr>

<?php
foreach ($students as $s) {
    echo "<tr>";
    echo "<td>".$s['roll']."</td>";
    echo "<td>".$s['name']."</td>";
    echo "<td>".$s['course']."</td>";
    echo "<td>".$s['marks']."</td>";
    echo "</tr>";
}
?>
</table>