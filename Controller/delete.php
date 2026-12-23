<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();

require_once __DIR__ . "/../Models/Registration.php";

// Admin check
$me = getStudentByStudentId($_SESSION["LoggedInStudentID"]);
if (!$me || $me["role"] !== "admin") {
    http_response_code(403);
    die("Access denied.");
}




// Record id 
$id = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid record ID."); }
if (!getStudentById($id)) { die("Student not found."); }

if (deleteStudent($id)) {
    $_SESSION["DashboardMessage"] = "Student deleted.";
} else {
    $_SESSION["DashboardMessage"] = "Delete failed.";
}

header("Location: ../Views/RegisteredStudents.php");
exit;