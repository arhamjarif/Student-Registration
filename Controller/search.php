<?php
require_once __DIR__ . "/../auth.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

require_once __DIR__ . "/../Models/Registration.php";

require_once __DIR__ . "/../Models/Registration.php";

// Login + admin check
$me = isset($_SESSION["LoggedInStudentID"])
    ? getStudentByStudentId($_SESSION["LoggedInStudentID"])
    : null;

if (!$me || $me["role"] !== "admin") {
    http_response_code(403);
    echo json_encode(["error" => "Access denied."]);
    exit;
}

$search = trim($_GET["search"] ?? "");
$students = [];

if ($search !== "") {
    $result = getStudents($search);
    while ($row = $result->fetch_assoc()) {
        $students[] = [
            "id"         => $row["id"],
            "name"       => $row["name"],
            "student_id" => $row["student_id"]
        ];
    }
}

echo json_encode($students);