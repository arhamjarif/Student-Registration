<?php
require_once __DIR__ . "/../auth.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");
require_once __DIR__ . "/../Model/Student.php";

$value = trim($_GET["value"] ?? "");

if ($value === "" || strlen($value) > 50) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid request."]);
    exit;
}

echo json_encode(["exists" => studentIdExists($value)]);
