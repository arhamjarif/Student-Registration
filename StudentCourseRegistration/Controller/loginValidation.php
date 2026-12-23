<?php

require_once __DIR__ . "/../auth.php";

postOnly();

require_once __DIR__ . "/../Model/Authentication.php";


$studentUsername = textInput($_POST, "username");

if ($studentUsername === "") {
    $studentUsername = textInput($_POST, "StudentUsername");
}

$studentPassword = $_POST["password"]
    ?? $_POST["StudentPassword"]
    ?? "";

$accountType = textInput($_POST, "AccountType");

// Default account type for student login
if ($accountType === "") {
    $accountType = "student";
}

$loginPage = ($accountType === "admin")
    ? "../View/admin-login.php"
    : "../View/login.php";


if (!in_array($accountType, ["student", "admin"], true)) {

    $_SESSION["LoginError"] = "Invalid account type.";

    header("Location: ../View/login.php");
    exit;

}

$account = null;

if (
    $studentUsername !== "" &&
    is_string($studentPassword) &&
    $studentPassword !== ""
) {

    $account = authenticateStudent(
        $studentUsername,
        $studentPassword
    );

}

if (!$account) {

    $_SESSION["LoginError"] = "Wrong username or password.";

    $_SESSION["LoginUsername"] = $studentUsername;

    header("Location: " . $loginPage);
    exit;

}


if (strtolower(trim($account["role"])) !== $accountType) {

    $_SESSION["LoginError"] =
        "This account cannot use this login page.";

    $_SESSION["LoginUsername"] = $studentUsername;

    header("Location: " . $loginPage);
    exit;

}

session_regenerate_id(true);

$_SESSION = [];

$_SESSION["LoggedInId"] = $account["id"];

$_SESSION["LoggedInUsername"] = $account["username"];

$_SESSION["Role"] = $account["role"];

if ($accountType === "student") {

    if (isset($_POST["rememberUsername"])) {

        setcookie(
            "remember_username",
            $account["username"],
            [
                "expires" => time() + (86400 * 7),
                "path" => "/StudentCourseRegistration/",
                "secure" => false,
                "httponly" => true,
                "samesite" => "Lax"
            ]
        );

    } else {

        setcookie(
            "remember_username",
            "",
            [
                "expires" => time() - 3600,
                "path" => "/StudentCourseRegistration/",
                "secure" => false,
                "httponly" => true,
                "samesite" => "Lax"
            ]
        );

    }

}

header("Location: ../View/dashboard.php");
exit;

?>
