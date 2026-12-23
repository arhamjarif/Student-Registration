<?php

require_once __DIR__ . "/../auth.php";

postOnly();

$_SESSION = [];


setcookie(
    session_name(),
    "",
    [
        "expires" => time() - 3600,
        "path" => "/StudentCourseRegistration/",
        "secure" => false,
        "httponly" => true,
        "samesite" => "Lax"
    ]
);


session_destroy();

header("Location: ../View/login.php");

exit;

?>
