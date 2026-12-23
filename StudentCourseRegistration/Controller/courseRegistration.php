<?php

require_once __DIR__ . "/../auth.php";

postOnly();
requireStudent();

require_once __DIR__ . "/../Model/Course.php";

$studentID = (int) $_SESSION["LoggedInId"];


$courseID = filter_input(INPUT_POST, "courseID", FILTER_VALIDATE_INT);

$semester = textInput($_POST, "semester");
$section = textInput($_POST, "section");
$classType = textInput($_POST, "classType");

$allowedSemesters = [
    "Spring 2026",
    "Summer 2026",
    "Fall 2026"
];

$allowedSections = ["A", "B", "C"];

$allowedClassTypes = [
    "Regular",
    "Retake",
    "Improvement"
];

if (
    !$courseID ||
    !in_array($semester, $allowedSemesters, true) ||
    !in_array($section, $allowedSections, true) ||
    !in_array($classType, $allowedClassTypes, true)
) {

    $_SESSION["RegistrationError"] = "Please provide valid registration information.";

    header("Location: ../View/register-courses.php");
    exit;

}

$course = getCourse($courseID);

if (!$course) {

    $_SESSION["RegistrationError"] = "Course not found.";

    header("Location: ../View/register-courses.php");
    exit;

}

if ((int) $course["available_seats"] <= 0) {

    $_SESSION["RegistrationError"] = "Sorry, this course is full.";

    header("Location: ../View/register-courses.php");
    exit;

}

if (courseAlreadyRegistered($studentID, $courseID, $semester)) {

    $_SESSION["RegistrationError"] =
        "You have already registered for this course in this semester.";

    header("Location: ../View/register-courses.php");
    exit;

}

$success = registerCourse(
    $studentID,
    $courseID,
    $semester,
    $section,
    $classType
);


if ($success) {

    $_SESSION["RegistrationMessage"] =
        "Course registered successfully!";

} else {

    $_SESSION["RegistrationError"] =
        "Registration failed. The course may be full or already registered.";

}


header("Location: ../View/register-courses.php");
exit;

?>
