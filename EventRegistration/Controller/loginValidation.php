<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/Authentication.php";

$loginID = trim($_POST["LoginID"] ?? "");
$loginPassword = $_POST["LoginPassword"] ?? "";

$account = authenticateStudent($loginID, $loginPassword);

if ($account === null) {
    $_SESSION["LoginError"] = "Incorrect Student ID/Password";
    $_SESSION["LoginID"] = $loginID;
    header("Location: ../View/event-index.php");
    exit;
}

session_regenerate_id(true);
$_SESSION = [];
$_SESSION["LoggedInName"] = $account["name"];
$_SESSION["LoggedInId"] = $account["id_number"];
$_SESSION["Role"] = $account["role"];

// Remember my Student ID: a seven day cookie that holds only the ID
if (isset($_POST["RememberID"])) {
    setcookie("RememberedStudentID", $account["id_number"],
        time() + 86400 * 7, $cookiePath, "", false, true);
} else {
    setcookie("RememberedStudentID", "", time() - 3600,
        $cookiePath, "", false, true);
}

header("Location: ../View/event-admin.php");
exit;
