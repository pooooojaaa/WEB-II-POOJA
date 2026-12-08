<?php
function convertString($string)
{
    if (strlen($string) < 3) {
        return strtoupper($string);
    }

    return substr($string, 0, -3) .
           strtoupper(substr($string, -3));
}

echo convertString("hello");
?>