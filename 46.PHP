<?php
$file = "students.csv";

// Add Student
if (isset($_POST['add'])) {
    $data = [
        $_POST['id'],
        $_POST['name'],
        $_POST['course']
    ];

    $fp = fopen($file, "a");
    fputcsv($fp, $data);
    fclose($fp);

    echo "Student added successfully.<br>";
}

// Update or Delete Student
if (isset($_POST['update']) || isset($_POST['delete'])) {

    $students = file_exists($file)
        ? array_map('str_getcsv', file($file))
        : [];

    $fp = fopen($file, "w");

    foreach ($students as $student) {

        if ($student[0] == $_POST['id']) {

            if (isset($_POST['update'])) {
                $student = [
                    $_POST['id'],
                    $_POST['name'],
                    $_POST['course']
                ];
                fputcsv($fp, $student);
            }

            if (isset($_POST['delete'])) {
                continue;
            }

        } else {
            fputcsv($fp, $student);
        }
    }

    fclose($fp);
    echo "Operation completed.<br>";
}

// Display and Search Students
$students = file_exists($file)
    ? array_map('str_getcsv', file($file))
    : [];

if (isset($_POST['search'])) {
    $students = array_filter($students, function($s) {
        return $s[0] == $_POST['search_id'];
    });
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Record System</title>
</head>
<body>

<h2>Student Record System</h2>

<form method="post">
    ID:
    <input type="text" name="id" required><br><br>

    Name:
    <input type="text" name="name"><br><br>

    Course:
    <input type="text" name="course"><br><br>

    <input type="submit" name="add" value="Add Student">
    <input type="submit" name="update" value="Update Student">
    <input type="submit" name="delete" value="Delete Student">
</form>

<hr>

<h3>Search Student</h3>

<form method="post">
    Enter Student ID:
    <input type="text" name="search_id" required>
    <input type="submit" name="search" value="Search">
</form>

<h3>Student Records</h3>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Course</th>
</tr>

<?php
foreach ($students as $s) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($s[0]) . "</td>";
    echo "<td>" . htmlspecialchars($s[1]) . "</td>";
    echo "<td>" . htmlspecialchars($s[2]) . "</td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>