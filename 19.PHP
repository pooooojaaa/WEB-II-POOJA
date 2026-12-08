<?php
function newString($string)
{
    $first = substr($string, 0, 3);
    return $first . $string . $first;
}

echo newString("Hello");
?>