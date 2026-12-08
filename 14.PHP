<?php
function calculateCars($people)
{
    return ceil($people / 5);
}

echo "Cars required: " . calculateCars(12);
?>