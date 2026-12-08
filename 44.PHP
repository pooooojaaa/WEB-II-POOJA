<?php

namespace First;

class Student {
    public function display() {
        echo "This is First Namespace.<br>";
    }
}

namespace Second;

class Student {
    public function display() {
        echo "This is Second Namespace.<br>";
    }
}

// Accessing classes from different namespaces

$obj1 = new \First\Student();
$obj1->display();

$obj2 = new \Second\Student();
$obj2->display();

?>