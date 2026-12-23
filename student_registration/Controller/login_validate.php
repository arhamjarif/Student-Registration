<?php
require_once __DIR__ . "/../auth.php";

require_once __DIR__ . "/../Models/authentication.php";




if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../Views/login.php");
    exit;
}

$errors = [];
$remember = isset($_POST["RememberStudentID"]);

$studentID       = trim($_POST["StudentID"] ?? "");
$studentPassword = $_POST["StudentPassword"] ?? "";

if (!$remember) {
    setcookie("RememberedStudentID", "", time() - 3600, "/", "", false, true);
}

// Student ID
if ($studentID === "") {
    $errors["StudentID"] = "Student ID is required";
}

// Password
if ($studentPassword === "") {
    $errors["StudentPassword"] = "Password is required";
}


if (empty($errors)) {

    $student = authenticateStudent($studentID, $studentPassword);

    
    if ($student)  {

        session_regenerate_id(true);
        $_SESSION["LoggedInStudentID"] = $student["student_id"];

        // Remember me
        if ($remember) {
            setcookie("RememberedStudentID", $student["student_id"], time() + 86400 * 7, "/", "", false, true);
        }

        header("Location: ../Views/dashboard.php");
        exit;

    } else {
        $errors["Login"] = "Wrong Student ID or Password";
    }
}


require __DIR__ . "/../Views/login.php";