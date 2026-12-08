<!DOCTYPE html>
<html>
<body>

<h3>User Registration</h3>

<form method="post">

Username: <input type="text" name="username"><br><br>

Email: <input type="text" name="email"><br><br>

Date of Birth:
<input type="text" name="dob" placeholder="MM-DD-YYYY"><br><br>

Phone: <input type="text" name="phone"><br><br>

<input type="submit" name="submit" value="Register">

</form>

<?php
if (isset($_POST['submit'])) {

    $error = [];

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $dob = trim($_POST['dob']);
    $phone = trim($_POST['phone']);

    if (!preg_match("/^[a-zA-Z0-9_]{4,}$/", $username))
        $error[] = "Invalid username";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $error[] = "Invalid email";

    $date = DateTime::createFromFormat('m-d-Y', $dob);

    if (!$date || $date->format('m-d-Y') != $dob)
        $error[] = "Invalid date of birth";

    if (!preg_match("/^[0-9]{10}$/", $phone))
        $error[] = "Invalid phone number";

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