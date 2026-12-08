<?php
$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection failed");
}

// Insert Course
if (isset($_POST['course'])) {
    $title = $_POST['title'];
    $duration = $_POST['duration'];

    $stmt = $conn->prepare(
        "INSERT INTO courses(title,duration,status)
         VALUES(?,?,'Active')"
    );
    $stmt->bind_param("ss", $title, $duration);
    $stmt->execute();
}

// Insert Student
if (isset($_POST['student'])) {
    $name = $_POST['name'];
    $course = $_POST['course_id'];
    $fee = $_POST['fee'];
    $roll = $_POST['rollno'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $dob = $_POST['dob'];

    $stmt = $conn->prepare(
        "INSERT INTO students
        (name,course_id,fee,rollno,phone,address,dob,status)
        VALUES(?,?,?,?,?,?,?,'Active')"
    );
    $stmt->bind_param(
        "sidssss", $name, $course, $fee,
        $roll, $phone, $address, $dob
    );
    $stmt->execute();
}

// Update Student
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];

    $stmt = $conn->prepare(
        "UPDATE students SET name=?, updated_at=NOW()
         WHERE id=?"
    );
    $stmt->bind_param("si", $name, $id);
    $stmt->execute();
}

// Delete Student
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM students WHERE id=$id");
}

// Display Students
$result = mysqli_query($conn,
    "SELECT students.*, courses.title
     FROM students
     JOIN courses ON students.course_id=courses.id"
);

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['name']." - ".$row['title']." - ";
    echo $row['fee']." ";
    echo "<a href='?delete=".$row['id']."'>Delete</a><br>";
}
?>

<h3>Add Course</h3>
<form method="POST">
    Title: <input name="title" required>
    Duration: <input name="duration" required>
    <button name="course">Save Course</button>
</form>

<h3>Add Student</h3>
<form method="POST">
    Name: <input name="name" required>
    Course ID: <input name="course_id" required>
    Fee: <input name="fee" required>
    Roll No: <input name="rollno" required>
    Phone: <input name="phone">
    Address: <input name="address">
    DOB: <input type="date" name="dob">
    <button name="student">Save Student</button>
</form>