<!DOCTYPE html>
<html>
<body>

<h3>Registration Form</h3>

<form method="post">
    Name: <input type="text" name="name"><br><br>
    Address: <input type="text" name="address"><br><br>
    Username: <input type="text" name="username"><br><br>
    Email: <input type="text" name="email"><br><br>
    Password: <input type="password" name="password"><br><br>
    Website: <input type="text" name="website"><br><br>
    Phone: <input type="text" name="phone"><br><br>

    Gender:
    <input type="radio" name="gender" value="Male">Male
    <input type="radio" name="gender" value="Female">Female
    <br><br>

    Course:
    <select name="course">
        <option value="">Select Course</option>
        <option value="BIM">BIM</option>
        <option value="BBA">BBA</option>
        <option value="BCA">BCA</option>
    </select>
    <br><br>

    <input type="submit" name="submit" value="Register">
</form>

<?php
if (isset($_POST['submit'])) {

    $error = [];

    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $website = trim($_POST['website']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'] ?? '';
    $course = $_POST['course'];

    if (!preg_match("/^[a-zA-Z ]+$/", $name))
        $error[] = "Invalid name";

    if (empty($address))
        $error[] = "Address is required";

    if (!preg_match("/^[a-zA-Z0-9_]{4,}$/", $username))
        $error[] = "Invalid username";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $error[] = "Invalid email";

    if (strlen($password) < 6)
        $error[] = "Password must be at least 6 characters";

    if (!filter_var($website, FILTER_VALIDATE_URL))
        $error[] = "Invalid website";

    if (!preg_match("/^[0-9]{10}$/", $phone))
        $error[] = "Phone must contain 10 digits";

    if (!in_array($gender, ["Male", "Female"]))
        $error[] = "Select gender";

    if (empty($course))
        $error[] = "Select course";

    if (empty($error)) {
        echo "Registration Successful!";
    } else {
        foreach ($error as $e) {
            echo $e . "<br>";
        }
    }
}
?>

</body>
</html>