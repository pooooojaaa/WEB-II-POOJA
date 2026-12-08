<?php
function divisible($number)
{
    if ($number % 5 == 0) {
        return true;
    } else {
        return false;
    }
}

var_dump(divisible(25));
?>