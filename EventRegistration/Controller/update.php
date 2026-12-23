<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Student.php";

$id = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid record ID."); }
if (!getStudent($id)) { die("Student not found."); }

$studentName = trim($_POST["name"] ?? "");
$studentID = trim($_POST["id_number"] ?? "");
$studentEmail = trim($_POST["email"] ?? "");
$seatNo = $_POST["seatno"] ?? "";

$emailmod = "/@(gmail|yahoo)\.com$/";
$idmod = "/^\d{2}-\d{5}-\d$/";

if ($studentName === "" || $studentID === "" || $studentEmail === "") {
    $message = "Please fill up all fields";
} elseif (strlen($studentName) > 100 ||
    !preg_match("/^[\p{L} .'-]+$/u", $studentName)) {
    $message = "Only letters, spaces, . ' and - allowed in the name.";
} elseif (!preg_match($idmod, $studentID)) {
    $message = "Please input valid student ID";
} elseif (!filter_var($studentEmail, FILTER_VALIDATE_EMAIL) ||
    !preg_match($emailmod, $studentEmail)) {
    $message = "Please input a valid email";
} elseif (!in_array($seatNo, ["1", "2"], true)) {
    $message = "Select 1 or 2 seats.";
} elseif (updateStudent($id, $studentName, $studentID, $studentEmail, (int) $seatNo)) {
    $_SESSION["AdminMessage"] = "Student updated.";
    header("Location: ../View/event-admin.php");
    exit;
} else {
    $message = "Update failed. Check the student ID.";
}

require __DIR__ . "/../View/event-edit.php";
