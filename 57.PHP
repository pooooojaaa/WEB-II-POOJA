<?php
setcookie("username", "Pooja", time()+3600, "/");
echo "Cookie created successfully";
?>
<?php
if (isset($_COOKIE['username'])) {
    echo "Username: " . $_COOKIE['username'];
} else {
    echo "Cookie not found";
}
?>