<?php
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

require_once __DIR__ . "/../Models/Registration.php";

$field = trim($_GET["field"] ?? "");
$value = trim($_GET["value"] ?? "");

if ($value === "" || strlen($value) > 254 ||
    !in_array($field, ["id", "email"], true)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid request."]);
    exit;
}

echo json_encode(["count" => countMatches($field, $value)]);