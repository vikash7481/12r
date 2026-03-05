<?php
session_start();

require_once "../classes/Services/StudentManager.php";
use App\Services\StudentManager;

$name=filter_input(INPUT_POST,"name",FILTER_SANITIZE_STRING);
$dob=$_POST['dob'];

$manager=new StudentManager();
$manager->loadFromJSON("../data/students.json");

$student=$manager->authenticate($name,$dob);

if($student){
$_SESSION['student']=[
"name"=>$student->name,
"email"=>$student->email,
"dob"=>$student->dob,
"courses"=>$student->courses
];
setcookie("last_visit",date("Y-m-d H:i:s"),time()+3600);
echo json_encode(["status"=>"success"]);
}else{
echo json_encode(["status"=>"fail"]);
}
?>