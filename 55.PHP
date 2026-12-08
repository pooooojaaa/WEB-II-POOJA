<?php
$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$course = $_POST['course'] ?? '';
$status = $_POST['status'] ?? '';
$roll = $_POST['roll_no'] ?? '';

$sql = "SELECT * FROM students
        WHERE (course = ? OR ? = '')
        AND (status = ? OR ? = '')
        AND (roll_no = ? OR ? = '')";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt, "ssssss",
    $course, $course,
    $status, $status,
    $roll, $roll
);

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Students</title>
</head>
<body>

<h2>Search Student Records</h2>

<form method="post">
    Course:
    <input type="text" name="course"
           value="<?php echo htmlspecialchars($course); ?>">

    Status:
    <select name="status">
        <option value="">All</option>
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
    </select>

    Roll Number:
    <input type="text" name="roll_no"
           value="<?php echo htmlspecialchars($roll); ?>">

    <input type="submit" value="Search">
</form>

<h3>Student Records</h3>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Roll Number</th>
    <th>Course</th>
    <th>Status</th>
</tr>

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['roll_no']) . "</td>";
        echo "<td>" . htmlspecialchars($row['course']) . "</td>";
        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>No records found</td></tr>";
}
?>

</table>
</body>
</html>