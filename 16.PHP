<?php
function addIf($string)
{
    if (str_starts_with($string, "if")) {
        return $string;
    } else {
        return "if " . $string;
    }
}

echo addIf("you are happy");
?>