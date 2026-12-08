<?php
session_start();

$_SESSION['username'] = "admin";
$_SESSION['last_activity'] = time();

header("Location: dashboard.php");
exit();
?>
<?php
session_start();

$timeout = 60;

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (time() - $_SESSION['last_activity'] > $timeout) {

    session_unset();
    session_destroy();

    header("Location: login.php");
    exit();
}

$_SESSION['last_activity'] = time();

echo "Welcome " . $_SESSION['username'];
?>

<br><a href="logout.php">Logout</a>
<?php
session_start();

session_unset();
session_destroy();

header("Location: login.php");
exit();
?>