<?php

require_once __DIR__ . "/../auth.php";

postOnly();
requireAdmin();

require_once __DIR__ . "/../Model/Course.php";

$courseID = filter_input(INPUT_POST, "courseID", FILTER_VALIDATE_INT);

if (!$courseID) {

    $_SESSION["CourseError"] = "Invalid course ID.";

    header("Location: ../View/courses.php");
    exit;

}

$course = getCourse($courseID);

if (!$course) {

    $_SESSION["CourseError"] = "Course not found.";

    header("Location: ../View/courses.php");
    exit;

}


$success = deleteCourse($courseID);

if ($success) {

    $_SESSION["CourseMessage"] = "Course deleted successfully!";

} else {

    $_SESSION["CourseError"] =
        "Unable to delete this course.";

}

header("Location: ../View/courses.php");
exit;

?>
