
<?php
$conn = mysqli_connect("localhost", "root", "", "college");

// Insert student
if (isset($_POST['save'])) {
    $name = trim($_POST['name']);
    $rank = $_POST['rank'];
    $status = $_POST['status'];

    if (!empty($name) && is_numeric($rank)) {

        $stmt = $conn->prepare(
            "INSERT INTO students
            (name, rank, status, created_by)
            VALUES (?, ?, ?, 'Admin')"
        );

        $stmt->bind_param("sis", $name, $rank, $status);
        $stmt->execute();

        echo "Student added successfully.";
    } else {
        echo "Invalid input.";
    }
}

// Delete student
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $conn->query("DELETE FROM students WHERE id=$id");
    echo "Student deleted successfully.";
}

// Update student
if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $name = trim($_POST['name']);
    $rank = $_POST['rank'];
    $status = $_POST['status'];

    if (!empty($name) && is_numeric($rank)) {
        $stmt = $conn->prepare(
            "UPDATE students SET name=?, rank=?,
            status=?, updated_by='Admin',
            updated_at=CURRENT_TIMESTAMP WHERE id=?"
        );

        $stmt->bind_param("sisi", $name, $rank, $status, $id);
        $stmt->execute();

        echo "Student updated successfully.";
    } else {
        echo "Invalid input.";
    }
}
?>

<!-- Student Form -->
<form method="POST">
    Name: <input type="text" name="name" required><br>
    Rank: <input type="number" name="rank" required><br>
    Status:
    <select name="status">
        <option>Active</option>
        <option>Inactive</option>
    </select><br>
    <input type="submit" name="save" value="Save">
</form>

<!-- Display Students -->
<?php
$result = mysqli_query($conn, "SELECT * FROM students");

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id']." ";
    echo $row['name']." ";
    echo $row['rank']." ";
    echo $row['status']." ";

    echo "<a href='?delete=".$row['id']."'>Delete</a><br>";
}
?>