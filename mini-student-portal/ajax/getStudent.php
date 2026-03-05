<?php
session_start();

if(!isset($_SESSION['student'])){
    header("Location: .../login.html");
    exit();
}

$student = $_SESSION['student'];

$response = [
"name"=>$student['name'],
"email"=>$student['email'],
"dob"=>$student['dob'],
"courses"=>$student['courses'],
"last_visit"=>$_COOKIE['last_visit'] ?? "First visit"
];

echo json_encode($response);