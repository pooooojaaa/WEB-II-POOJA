<?php
function findString($array, $string)
{
    return array_search($string, $array);
}

$fruits = array("Apple", "Mango", "Banana");

echo findString($fruits, "Mango");
?>