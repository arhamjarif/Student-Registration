<?php
require_once __DIR__ . "/../auth.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

if (($_SESSION["Role"] ?? "") !== "admin") {
    http_response_code(403);
    echo json_encode(["error" => "Access denied."]);
    exit;
}

require_once __DIR__ . "/../Model/Student.php";

$search = trim($_GET["search"] ?? "");
$students = [];

if ($search !== "") {
    $result = getStudents($search);
    while ($row = $result->fetch_assoc()) {
        $students[] = ["id" => $row["id"], "name" => $row["name"],
            "id_number" => $row["id_number"]];
    }
}

echo json_encode($students);
