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

$search = trim($_GET["search"] ?? "");
$result = getStudents($search);
$total  = $result->num_rows;