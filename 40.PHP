<?php

class Person {

    public $name;
    public $age;

    function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    function display() {
        echo "Name: " . $this->name . "<br>";
        echo "Age: " . $this->age . "<br>";
    }
}

class Student extends Person {

    function showStudent() {
        $this->display();
        echo "Role: Student<br>";
    }
}

class Teacher extends Person {

    function showTeacher() {
        $this->display();
        echo "Role: Teacher<br>";
    }
}

$s = new Student("Ram", 20);
$t = new Teacher("Hari", 35);

$s->showStudent();

echo "<br>";

$t->showTeacher();

?>