<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Student.php";

$id = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid record ID."); }
if (!getStudent($id)) { die("Student not found."); }

if (deleteStudent($id)) {
    $_SESSION["AdminMessage"] = "Student deleted.";
} else {
    $_SESSION["AdminMessage"] = "Delete failed.";
}
header("Location: ../View/event-admin.php");
exit;
