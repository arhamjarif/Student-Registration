<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../Models/Registration.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../Views/register.php");
    exit;
}

$errors = [];

//  Form values 
$studentName       = trim($_POST["StudentName"] ?? "");
$studentID         = trim($_POST["StudentID"] ?? "");
$studentEmail      = trim($_POST["StudentEmail"] ?? "");
$studentDOB        = trim($_POST["StudentDOB"] ?? "");
$studentGender     = $_POST["StudentGender"] ?? "";
$studentPhone      = trim($_POST["StudentPhone"] ?? "");
$studentAddress    = trim($_POST["StudentAddress"] ?? "");
$studentCountry    = $_POST["StudentCountry"] ?? "";
$studentDepartment = $_POST["StudentDepartment"] ?? "";
$studentPassword   = $_POST["StudentPassword"] ?? "";
$confirmPassword   = $_POST["StudentConfirmPassword"] ?? "";


//  Name 
if ($studentName === "") {
    $errors["StudentName"] = "Name is required.";
} elseif (strlen($studentName) < 4) {
    $errors["StudentName"] = "Name must be at least 4 characters.";
} elseif (!preg_match("/^[\p{L} '-]+$/u", $studentName)) {
    $errors["StudentName"] = "Only letters, spaces, ' and - allowed.";
}


// Student ID 
if ($studentID === "") {
    $errors["StudentID"] = "Student ID is required.";
} elseif (strlen($studentID) < 4) {
    $errors["StudentID"] = "ID must be at least 4 characters.";
} elseif (!preg_match("/^[0-9-]+$/", $studentID)) {
    $errors["StudentID"] = "Only digits and hyphen (-) allowed.";
}


//  Email 
if ($studentEmail === "") {
    $errors["StudentEmail"] = "Email is required.";
} elseif (preg_match("/\s/", $studentEmail)) {
    $errors["StudentEmail"] = "Email cannot contain spaces.";
} elseif (!preg_match("/^[A-Za-z0-9._%+@-]+$/", $studentEmail)) {
    $errors["StudentEmail"] = "Invalid character in email.";
} elseif (!preg_match("/[A-Za-z]/", $studentEmail)) {
    $errors["StudentEmail"] = "Email must contain a letter.";
} elseif (!preg_match("/[0-9]/", $studentEmail)) {
    $errors["StudentEmail"] = "Email must contain at least one digit.";
} elseif (strpos($studentEmail, "@") === false) {
    $errors["StudentEmail"] = "Email must contain @ symbol.";
} elseif (count(explode("@", $studentEmail)) !== 2 || explode("@", $studentEmail)[0] === "") {
    $errors["StudentEmail"] = "Invalid email address.";
} elseif (!preg_match("/^[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(\.[A-Za-z]{2,})+$/", $studentEmail)) {
    $errors["StudentEmail"] = "Invalid email address.";

} elseif (!filter_var($studentEmail, FILTER_VALIDATE_EMAIL)) {
    $errors["StudentEmail"] = "Invalid email address.";
}


// Date of Birth 
if ($studentDOB === "") {
    $errors["StudentDOB"] = "Date of birth is required.";
} else {
    $parts = explode("-", $studentDOB);

    if (count($parts) !== 3) {
        $errors["StudentDOB"] = "Day, month and year cannot be 0.";
    } else {
        $year  = (int)$parts[0];
        $month = (int)$parts[1];
        $day   = (int)$parts[2];

        if ($year === 0 || $month === 0 || $day === 0 || !checkdate($month, $day, $year)) {
            $errors["StudentDOB"] = "Day, month and year cannot be 0.";
        } elseif ($year < 1900) {
            $errors["StudentDOB"] = "Please enter a valid year (1900 or later).";
        } elseif ($studentDOB > date("Y-m-d")) {
            $errors["StudentDOB"] = "Date of birth cannot be in the future.";
        }
    }
}


//  Gender 
if (!in_array($studentGender, ["male", "female", "other"], true)) {
    $errors["StudentGender"] = "Select a gender.";
}


//  Phone 
if ($studentPhone === "") {
    $errors["StudentPhone"] = "Phone number is required.";
} elseif (!preg_match("/^[0-9]{11}$/", $studentPhone)) {
    $errors["StudentPhone"] = "Phone number must be exactly 11 digits.";
}


// Address 
if ($studentAddress === "") {
    $errors["StudentAddress"] = "Address is required.";
}


// Country 
if (!in_array($studentCountry, ["Bangladesh", "India", "Other"], true)) {
    $errors["StudentCountry"] = "Select a country.";
}


// Department 
if (!in_array($studentDepartment, ["CSE", "EEE", "BBA", "English"], true)) {
    $errors["StudentDepartment"] = "Select a department.";
}


// Photo (optional) 
$photoExtension = "";
$temporaryPath  = "";

if (isset($_FILES["StudentPhoto"])) {
    $studentPhoto = $_FILES["StudentPhoto"];

    if ($studentPhoto["error"] !== UPLOAD_ERR_NO_FILE) {
        if ($studentPhoto["error"] !== UPLOAD_ERR_OK) {
            $errors["StudentPhoto"] = "Upload failed.";
        } elseif ($studentPhoto["size"] > 2 * 1024 * 1024) {
            $errors["StudentPhoto"] = "Maximum size is 2 MB.";
        } else {
            $temporaryPath = $studentPhoto["tmp_name"];
            $mimeType = mime_content_type($temporaryPath);

            if ($mimeType === "image/jpeg") {
                $photoExtension = ".jpg";
            } elseif ($mimeType === "image/png") {
                $photoExtension = ".png";
            } else {
                $errors["StudentPhoto"] = "Only JPG or PNG allowed.";
            }
        }
    }
}


//  Password 
if ($studentPassword === "") {
    $errors["StudentPassword"] = "Password is required.";
} elseif (strlen($studentPassword) < 8) {
    $errors["StudentPassword"] = "Password must be at least 8 characters.";
} elseif (!preg_match("/[A-Z]/", $studentPassword)) {
    $errors["StudentPassword"] = "Password must contain an uppercase letter.";
} elseif (!preg_match("/[a-z]/", $studentPassword)) {
    $errors["StudentPassword"] = "Password must contain a lowercase letter.";
} elseif (!preg_match("/[0-9]/", $studentPassword)) {
    $errors["StudentPassword"] = "Password must contain a number.";
} elseif (!preg_match("/[^A-Za-z0-9]/", $studentPassword)) {
    $errors["StudentPassword"] = "Password must contain a special character.";
}


//  Confirm Password 
if ($confirmPassword === "") {
    $errors["StudentConfirmPassword"] = "Please confirm your password.";
} elseif ($confirmPassword !== $studentPassword) {
    $errors["StudentConfirmPassword"] = "Passwords do not match.";
}


//  Duplicate check  

if (!isset($errors["StudentID"]) && studentIdExists($studentID)) {
    $errors["StudentID"] = "This Student ID has already registered. Just login to your account.";
}
if (!isset($errors["StudentEmail"]) && emailExists($studentEmail)) {
    $errors["StudentEmail"] = "This Email has already registered. Just login to your account.";
}


//  Save 
if (empty($errors)) {

    $photoName = "";
    $uploadDir = __DIR__ . "/../uploads/";

    
    if ($photoExtension !== "") {
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $photoName = bin2hex(random_bytes(16)) . $photoExtension;

        if (!move_uploaded_file($temporaryPath, $uploadDir . $photoName)) {
            $errors["StudentPhoto"] = "Could not save photo.";
            $photoName = "";
        }
    }

    if (empty($errors)) {
        
        $hashedPassword = password_hash($studentPassword, PASSWORD_DEFAULT);

        
        if (registerStudent(
                $studentName, $studentID, $studentEmail, $studentDOB,
                $studentGender, $studentPhone, $studentAddress,
                $studentCountry, $studentDepartment, $photoName,
                $hashedPassword)) {

            require __DIR__ . "/../Views/success.php";
            exit;
        }

       
        if ($photoName !== "") {
            unlink($uploadDir . $photoName);
        }
        $errors["General"] = "Registration failed. Please try again.";
    }
}


require __DIR__ . "/../Views/register.php";