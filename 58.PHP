<?php

// Create cookie
if (isset($_GET['create'])) {
    setcookie("user", "Pooja", time()+3600, "/");
    echo "Cookie created. Refresh the page.";
}

// Access cookie
elseif (isset($_GET['access'])) {
    if (isset($_COOKIE['user'])) {
        echo "Cookie value: " . $_COOKIE['user'];
    } else {
        echo "Cookie not found";
    }
}

// Destroy cookie
elseif (isset($_GET['destroy'])) {
    setcookie("user", "", time()-3600, "/");
    echo "Cookie destroyed";
}

?>

<a href="?create">Create</a><br>
<a href="?access">Access</a><br>
<a href="?destroy">Destroy</a>