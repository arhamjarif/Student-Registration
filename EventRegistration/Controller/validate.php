<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/Student.php";

$studentName = trim($_POST["name"] ?? "");
$studentID = trim($_POST["id"] ?? "");
$studentEmail = trim($_POST["email"] ?? "");
$studentPassword = $_POST["password"] ?? "";
$seatNo = $_POST["seatno"] ?? "";

$emailmod = "/@(gmail|yahoo)\.com$/";
$idmod = "/^\d{2}-\d{5}-\d$/";

$errors = [];

// Name validation
if ($studentName === "") {
    $errors["name"] = "Name is required.";
} elseif (strlen($studentName) > 100 ||
    !preg_match("/^[\p{L} .'-]+$/u", $studentName)) {
    $errors["name"] = "Only letters, spaces, . ' and - allowed.";
}

// Student ID validation
if ($studentID === "") {
    $errors["id"] = "Student ID is required.";
} elseif (!preg_match($idmod, $studentID)) {
    $errors["id"] = "Please input valid student ID";
} elseif (studentIdExists($studentID)) {
    $errors["id"] = "Student ID already exists.";
}

// Email validation
if ($studentEmail === "") {
    $errors["email"] = "Email is required.";
} elseif (!filter_var($studentEmail, FILTER_VALIDATE_EMAIL) ||
    !preg_match($emailmod, $studentEmail)) {
    $errors["email"] = "Please input a valid email";
}

// Password validation
if (strlen($studentPassword) < 6) {
    $errors["password"] = "Use at least 6 characters.";
}

// Seat validation
if (!in_array($seatNo, ["1", "2"], true)) {
    $errors["seatno"] = "Select 1 or 2 seats.";
}

// Student ID card validation
$uploadedName = "";
$cardExtension = "";

$studentCard = $_FILES["idcard"] ?? null;

if ($studentCard === null || $studentCard["error"] === UPLOAD_ERR_NO_FILE) {
    $errors["idcard"] = "Student ID card is required.";
} elseif ($studentCard["error"] === UPLOAD_ERR_INI_SIZE ||
    $studentCard["error"] === UPLOAD_ERR_FORM_SIZE) {
    $errors["idcard"] = "Maximum size is 2 MB.";
} elseif ($studentCard["error"] !== UPLOAD_ERR_OK) {
    $errors["idcard"] = "Upload failed.";
} elseif ($studentCard["size"] > 2 * 1024 * 1024) {
    $errors["idcard"] = "Maximum size is 2 MB.";
} else {
    $temporaryPath = $studentCard["tmp_name"];
    $mimeType = mime_content_type($temporaryPath);

    if ($mimeType === "image/jpeg") {
        $cardExtension = ".jpg";
    } elseif ($mimeType === "image/png") {
        $cardExtension = ".png";
    } else {
        $errors["idcard"] = "Only JPG or PNG allowed.";
    }
}

// Save card only after all validation passes
if (empty($errors) && $cardExtension !== "") {
    $uploadedName = bin2hex(random_bytes(16)) . $cardExtension;
    $destination = __DIR__ . "/../uploads/" . $uploadedName;

    if (!move_uploaded_file($temporaryPath, $destination)) {
        $errors["idcard"] = "Could not save the ID card.";
    }
}

// Save the student
if (empty($errors)) {
    $hash = password_hash($studentPassword, PASSWORD_DEFAULT);

    if (registerStudent($studentName, $studentID, $studentEmail,
        (int) $seatNo, $uploadedName, $hash)) {
        $_SESSION["RegisterMessage"] = "Registration successful. You can now log in.";
        header("Location: ../View/event-index.php#regform");
        exit;
    }

    // remove the card if the INSERT failed
    unlink($destination);
    $errors["Form"] = "Could not save. Check your student ID.";
}

if (!empty($errors) && !isset($errors["Summary"])) {
    $errors["Summary"] = "Registration failed. Please fix the errors below.";
}

require __DIR__ . "/../View/event-index.php";
