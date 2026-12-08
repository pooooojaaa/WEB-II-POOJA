<?php

// Function to convert minutes into seconds
function convertMinutes($minutes)
{
    $seconds = $minutes * 60;
    return $seconds;
}

// Calling the function
$minutes = 10;
$result = convertMinutes($minutes);

// Displaying the result
echo "Minutes: " . $minutes . "<br>";
echo "Seconds: " . $result;

?>