<?php

require_once __DIR__ . "/../auth.php";

postOnly();
requireAdmin();

require_once __DIR__ . "/../Model/Course.php";

$courseID = filter_input(INPUT_POST, "courseID", FILTER_VALIDATE_INT);

$courseCode = strtoupper(textInput($_POST, "courseCode"));
$courseName = textInput($_POST, "courseName");
$department = strtoupper(textInput($_POST, "department"));

$credit = filter_input(INPUT_POST, "credit", FILTER_VALIDATE_INT);
$seats = filter_input(INPUT_POST, "availableSeats", FILTER_VALIDATE_INT);


if (!$courseID || !getCourse($courseID)) {

    $_SESSION["CourseError"] = "Invalid course information.";

    header("Location: ../View/courses.php");
    exit;

}


if (!preg_match("/^[A-Z]{2,5}[0-9]{3,4}$/", $courseCode)) {

    $_SESSION["CourseError"] = "Invalid course code.";

    header("Location: ../View/update-course.php?id=" . $courseID);
    exit;

}

if ($courseName === "" || strlen($courseName) > 100) {

    $_SESSION["CourseError"] = "Please enter a valid course name.";

    header("Location: ../View/update-course.php?id=" . $courseID);
    exit;

}

$allowedDepartments = ["CSE", "EEE", "BBA"];

if (!in_array($department, $allowedDepartments, true)) {

    $_SESSION["CourseError"] = "Invalid department.";

    header("Location: ../View/update-course.php?id=" . $courseID);
    exit;

}

if ($credit === false || $credit < 1 || $credit > 6) {

    $_SESSION["CourseError"] = "Credit must be between 1 and 6.";

    header("Location: ../View/update-course.php?id=" . $courseID);
    exit;

}

if ($seats === false || $seats < 0 || $seats > 500) {

    $_SESSION["CourseError"] = "Available seats must be between 0 and 500.";

    header("Location: ../View/update-course.php?id=" . $courseID);
    exit;

}

$success = updateCourse(
    $courseID,
    $courseCode,
    $courseName,
    $department,
    $credit,
    $seats
);


if ($success) {

    $_SESSION["CourseMessage"] = "Course updated successfully!";

} else {

    $_SESSION["CourseError"] =
        "Course update failed. Course code may already exist.";

}

header("Location: ../View/courses.php");
exit;

?>
