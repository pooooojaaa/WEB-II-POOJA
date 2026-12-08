<?php
class Student {

    public static $count = 0;

    public function __construct() {
        self::$count++;
    }

    public static function displayCount() {
        echo "Total Students: " . self::$count;
    }
}

$s1 = new Student();
$s2 = new Student();
$s3 = new Student();

Student::displayCount();
?>