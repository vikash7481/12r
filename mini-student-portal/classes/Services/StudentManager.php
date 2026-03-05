<?php
namespace App\Services;

use App\Models\Student;

require_once __DIR__."/../Models/Student.php";
require_once "FileHandler.php";
require_once "JsonLoadable.php";
require_once "LoggerTrait.php";

class StudentManager extends FileHandler implements JsonLoadable{

use LoggerTrait;

private $students=[];

public function readFile($file){
return file_get_contents($file);
}

public function writeFile($file,$data){
file_put_contents($file,$data);
}

public function loadFromJSON($file){

$data=$this->readFile($file);
$arr=json_decode($data,true);

foreach($arr as $s){

$this->students[]=new Student(
$s['name'],
$s['email'],
$s['dob'],
$s['courses']
);

}

}

public function authenticate($name,$dob){

foreach($this->students as $s){

if($s->name==$name && $s->dob==$dob){
$this->log("Login success for ".$name);
return $s;
}

}

$this->log("Login failed");
return null;

}

}
?>