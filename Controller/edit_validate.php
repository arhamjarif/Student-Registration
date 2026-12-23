<?php
require_once __DIR__ . "/../auth.php";
requireLogin();

require_once __DIR__ . "/../Models/Registration.php";

// Admin check
$me = getStudentByStudentId($_SESSION["LoggedInStudentID"]);
if (!$me || $me["role"] !== "admin") {
    http_response_code(403);
    die("Access denied.");
}


$id = filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid record ID."); }

// old data load
$student = getStudentById($id);
if (!$student) { die("Student not found."); }

$errors     = $errors     ?? [];
$name       = $name       ?? $student["name"];
$studentID  = $studentID  ?? $student["student_id"];
$email      = $email      ?? $student["email"];
$phone      = $phone      ?? $student["phone"];
$address    = $address    ?? $student["address"];
$country    = $country    ?? $student["country"];
$department = $department ?? $student["department"];