<?php
function compare($str1, $str2)
{
    if (strlen($str1) == strlen($str2)) {
        return true;
    } else {
        return false;
    }
}

var_dump(compare("Hello", "World"));
?>