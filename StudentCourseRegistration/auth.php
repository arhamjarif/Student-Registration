<?php
if (session_status() === PHP_SESSION_NONE) {

    session_name("StudentCourseRegistrationSession");

    session_set_cookie_params([
        "lifetime" => 0,
        "path" => "/StudentCourseRegistration/",
        "httponly" => true,
        "samesite" => "Lax"
    ]);

    session_start();
}

function csrfToken() {

    if (empty($_SESSION["csrf_token"])) {

        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

    }

    return $_SESSION["csrf_token"];
}

function checkCsrf() {

    if (
        !isset($_POST["csrf"]) ||
        !isset($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf"])
    ) {

        return false;

    }

    return true;
}

function postOnly() {

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {

        http_response_code(405);
        die("Invalid request method.");

    }

    if (!checkCsrf()) {

        http_response_code(403);
        die("Invalid request: CSRF validation failed.");

    }

}

function requireLogin() {

    if (!isset($_SESSION["LoggedInId"])) {

        header("Location: login.php");
        exit;

    }

}

function requireAdmin() {

    requireLogin();

    if (($_SESSION["Role"] ?? "") !== "admin") {

        http_response_code(403);
        die("Access denied.");

    }

}
function requireStudent() {

    requireLogin();

    if (($_SESSION["Role"] ?? "") !== "student") {

        http_response_code(403);
        die("Access denied.");

    }

}
function textInput($source, $key) {

    return trim($source[$key] ?? "");

}

function e($value) {

    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        "UTF-8"
    );

}

?>
