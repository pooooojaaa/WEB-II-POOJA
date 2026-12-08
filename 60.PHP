<?php
session_start();

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "12345") {

        $_SESSION['username'] = $username;

        setcookie("user", $username, time()+3600, "/");

        header("Location: dashboard.php");
        exit();

    } else {
        echo "Invalid Login";
    }
}
?>

<form method="post">
    Username:
    <input type="text" name="username"><br><br>

    Password:
    <input type="password" name="password"><br><br>

    <input type="submit" name="login" value="Login">
</form>
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

echo "Welcome to Dashboard, " . $_SESSION['username'];
?>

<br><a href="logout.php">Logout</a>
<?php
session_start();

session_unset();
session_destroy();

setcookie("user", "", time()-3600, "/");

echo "Logout Successful";
?>