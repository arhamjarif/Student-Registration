
<?php

require_once __DIR__ . "/../auth.php";

postOnly();
requireAdmin();

require_once __DIR__ . "/../Model/Student.php";

$studentID = filter_input(INPUT_POST, "studentID", FILTER_VALIDATE_INT);

if (!$studentID) {

    $_SESSION["StudentError"] = "Invalid student ID.";

    header("Location: ../View/students.php");
    exit;

}

$student = getStudent($studentID);

if (!$student) {

    $_SESSION["StudentError"] = "Student not found.";

    header("Location: ../View/students.php");
    exit;

}

$role = strtolower(trim($student["role"] ?? ""));

if ($role !== "student") {

    $_SESSION["StudentError"] =
        "Admin accounts cannot be deleted from this page.";

    header("Location: ../View/students.php");
    exit;

}

$success = deleteStudent($studentID);


if ($success) {

    $_SESSION["StudentMessage"] =
        "Student deleted successfully!";

} else {

    $_SESSION["StudentError"] =
        "Unable to delete student.";

}

header("Location: ../View/students.php");
exit;

?>
