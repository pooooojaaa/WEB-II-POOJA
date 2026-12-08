<?php
function newString($string)
{
    $last = substr($string, -1);
    return $last . $string . $last;
}

echo newString("Hello");
?>