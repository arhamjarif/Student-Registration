<?php
require_once __DIR__ . "/../auth.php";
requireLogin();

require_once __DIR__ . "/../Models/Registration.php";

// Admin check
$me = getStudentByStudentId($_SESSION["LoggedInStudentID"]);
if (!$me || $me["role"] !== "admin") {
    http_response_code(403);
    die("Access denied.");
}

//  POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../Views/RegisteredStudents.php");
    exit;
}

// Record id
$id = filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid record ID."); }
if (!getStudentById($id)) { die("Student not found."); }

$errors = [];

// Form values
$name       = trim($_POST["StudentName"] ?? "");
$studentID  = trim($_POST["StudentID"] ?? "");
$email      = trim($_POST["StudentEmail"] ?? "");
$phone      = trim($_POST["StudentPhone"] ?? "");
$address    = trim($_POST["StudentAddress"] ?? "");
$country    = $_POST["StudentCountry"] ?? "";
$department = $_POST["StudentDepartment"] ?? "";

//  Name 
if ($name === "") {
    $errors["StudentName"] = "Name is required.";
} elseif (strlen($name) < 4) {
    $errors["StudentName"] = "Name must be at least 4 characters.";
} elseif (!preg_match("/^[\p{L} '-]+$/u", $name)) {
    $errors["StudentName"] = "Only letters, spaces, ' and - allowed.";
}

//  Student ID 
if ($studentID === "") {
    $errors["StudentID"] = "Student ID is required.";
} elseif (strlen($studentID) < 4) {
    $errors["StudentID"] = "ID must be at least 4 characters.";
} elseif (!preg_match("/^[0-9-]+$/", $studentID)) {
    $errors["StudentID"] = "Only digits and hyphen (-) allowed.";
}

//  Email 
if ($email === "") {
    $errors["StudentEmail"] = "Email is required.";
} elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["StudentEmail"] = "Invalid email address.";
}

// Phone 
if ($phone === "") {
    $errors["StudentPhone"] = "Phone number is required.";
} elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
    $errors["StudentPhone"] = "Phone number must be exactly 11 digits.";
}

// Address 
if ($address === "") {
    $errors["StudentAddress"] = "Address is required.";
}

//  Country 
if (!in_array($country, ["Bangladesh", "India", "Other"], true)) {
    $errors["StudentCountry"] = "Select a country.";
}

// Department
if (!in_array($department, ["CSE", "EEE", "BBA", "English"], true)) {
    $errors["StudentDepartment"] = "Select a department.";
}

//  Duplicate check  
if (!isset($errors["StudentID"]) && studentIdExistsForOther($studentID, $id)) {
    $errors["StudentID"] = "This Student ID already belongs to another student.";
}
if (!isset($errors["StudentEmail"]) && emailExistsForOther($email, $id)) {
    $errors["StudentEmail"] = "This Email already belongs to another student.";
}

//  Save 
if (empty($errors)) {
    if (updateStudent($id, $name, $studentID, $email, $phone,
                      $address, $country, $department)) {
        $_SESSION["DashboardMessage"] = "Student updated.";
        header("Location: ../Views/RegisteredStudents.php");
        exit;
    }
    $errors["General"] = "Update failed. Please try again.";
}


require __DIR__ . "/../Views/edit.php";