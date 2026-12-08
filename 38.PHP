<?php

class Student {

    public $name;

    // Constructor
    function __construct($name) {
        $this->name = $name;
        echo "Student object created.<br>";
    }

    // Display method
    function display() {
        echo "Student Name: " . $this->name . "<br>";
    }

    // Destructor
    function __destruct() {
        echo "Student object destroyed.";
    }
}

$obj = new Student("Pooja");

$obj->display();

unset($obj);

?>