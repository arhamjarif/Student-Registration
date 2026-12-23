<?php
require_once __DIR__ . "/../auth.php";

header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

if (!isset($_SESSION["LoggedInId"])) {
    http_response_code(401);
    echo json_encode(["error" => "Please log in first."]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed."]);
    exit;
}

require_once __DIR__ . "/../Model/Course.php";

$search = trim($_GET["q"] ?? "");

if (strlen($search) > 100) {
    http_response_code(400);
    echo json_encode(["error" => "Search text is too long."]);
    exit;
}

$courses = getCourses($search);

$result = [];

foreach ($courses as $course) {

    $seats = (int) $course["available_seats"];

    $result[] = [
        "id" => (int) $course["id"],
        "course_code" => $course["course_code"],
        "course_name" => $course["course_name"],
        "department" => $course["department"],
        "credit" => (int) $course["credit"],
        "available_seats" => $seats,
        "status" => $seats > 0 ? "Available" : "Full"
    ];
}

echo json_encode($result);
exit;
?>
