<?php
namespace App\Models;

class Student{

public $name;
public $email;
public $dob;
public $courses;

public function __construct($name,$email,$dob,$courses){
$this->name=$name;
$this->email=$email;
$this->dob=$dob;
$this->courses=$courses;
}

}
?>