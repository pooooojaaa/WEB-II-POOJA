<?php
class Student {

    public $name = "Pooja";
    private $age = 20;
    protected $course = "BIM";

    public function display() {
        echo "Name: " . $this->name . "<br>";
        echo "Age: " . $this->age . "<br>";
        echo "Course: " . $this->course . "<br>";
    }
}

class Details extends Student {

    public function showCourse() {
        echo "Course: " . $this->course;
    }
}

$obj = new Student();

echo "Public Property: " . $obj->name . "<br>";

$obj->display();

echo "<br>";

$obj2 = new Details();
$obj2->showCourse();

?>