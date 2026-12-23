<?php

require_once __DIR__ . "/../auth.php";

postOnly();
requireAdmin();

require_once __DIR__ . "/../Model/Student.php";

$studentID = filter_input(INPUT_POST, "studentID", FILTER_VALIDATE_INT);

$studentName = textInput($_POST, "studentName");
$studentCode = textInput($_POST, "studentCode");


if (!$studentID || !getStudent($studentID)) {

    $_SESSION["StudentError"] = "Invalid student information.";

    header("Location: ../View/students.php");
    exit;

}


if (
    $studentName === "" ||
    strlen($studentName) > 100 ||
    !preg_match("/^[\p{L}\s.'-]+$/u", $studentName)
) {

    $_SESSION["StudentError"] = "Please enter a valid student name.";

    header("Location: ../View/update-student.php?id=" . $studentID);
    exit;

}


if (
    $studentCode === "" ||
    strlen($studentCode) > 50 ||
    !preg_match("/^[A-Za-z0-9-]+$/", $studentCode)
) {

    $_SESSION["StudentError"] = "Please enter a valid student ID.";

    header("Location: ../View/update-student.php?id=" . $studentID);
    exit;

}

$success = updateStudent(
    $studentID,
    $studentName,
    $studentCode
);


if ($success) {

    $_SESSION["StudentMessage"] =
        "Student information updated successfully!";

} else {

    $_SESSION["StudentError"] =
        "Student update failed. Student ID may already exist.";

}

header("Location: ../View/students.php");
exit;

?>
