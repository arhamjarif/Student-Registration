<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
$studentID = $_SESSION["LoggedInStudentID"];


require_once __DIR__ . "/../Models/Registration.php";


$student = getStudentByStudentId($studentID);

if (!$student) {
    die("Student information not found.");
}