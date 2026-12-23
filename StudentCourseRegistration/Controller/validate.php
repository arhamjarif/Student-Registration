<?php

require_once __DIR__ . "/../auth.php";

postOnly();
require_once __DIR__ . "/../Model/Student.php";

$studentName = textInput($_POST, "StudentName");

$studentID = textInput($_POST, "StudentID");

$studentUsername = textInput($_POST, "StudentUsername");

$studentEmail = textInput($_POST, "StudentEmail");

$studentPassword = $_POST["StudentPassword"] ?? "";

$studentDepartment = textInput($_POST, "StudentDepartment");

$errors = [];

if (
    $studentName === "" ||
    strlen($studentName) > 100 ||
    !preg_match("/^[\p{L} '-]+$/u", $studentName)
) {

    $errors["StudentName"] =
        "Enter a valid name.";

}

if (
    !preg_match("/^[A-Za-z0-9-]{1,50}$/", $studentID)
) {

    $errors["StudentID"] =
        "Enter a valid student ID.";

}

if (
    !preg_match("/^[A-Za-z0-9_]{3,50}$/", $studentUsername)
) {

    $errors["StudentUsername"] =
        "Username must contain 3-50 letters, numbers or underscores.";

}

if (
    strlen($studentEmail) > 254 ||
    !filter_var($studentEmail, FILTER_VALIDATE_EMAIL)
) {

    $errors["StudentEmail"] =
        "Enter a valid email address.";

}

if (
    !is_string($studentPassword) ||
    strlen($studentPassword) < 8 ||
    strlen($studentPassword) > 72
) {

    $errors["StudentPassword"] =
        "Password must be 8-72 characters.";

}

$allowedDepartments = ["CSE", "EEE", "BBA"];

if (
    !in_array($studentDepartment, $allowedDepartments, true)
) {

    $errors["StudentDepartment"] =
        "Please select a valid department.";

}

if (
    !isset($errors["StudentID"]) &&
    studentIdExists($studentID)
) {

    $errors["StudentID"] =
        "This Student ID is already registered.";

}

if (
    !isset($errors["StudentUsername"]) &&
    usernameExists($studentUsername)
) {

    $errors["StudentUsername"] =
        "This username is already taken.";

}


if (!empty($errors)) {

    require __DIR__ . "/../View/register.php";

    exit;

}

$passwordHash = password_hash(
    $studentPassword,
    PASSWORD_DEFAULT
);

$result = registerStudent(
    $studentID,
    $studentName,
    $studentEmail,
    $studentUsername,
    $passwordHash,
    $studentDepartment
);

if ($result) {

    $_SESSION["LoginMessage"] =
        "Registration successful! Please log in.";

    header("Location: ../View/login.php");

    exit;

} else {

    $errors["Form"] =
        "Registration failed. Please try again.";

    require __DIR__ . "/../View/register.php";

    exit;

}

?>
