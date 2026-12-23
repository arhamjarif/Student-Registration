<?php

require_once __DIR__ . "/../auth.php";

header("Content-Type: application/json; charset=UTF-8");

header("Cache-Control: no-store");

if ($_SERVER["REQUEST_METHOD"] !== "GET") {

    http_response_code(405);

    echo json_encode([
        "error" => "Method not allowed."
    ]);

    exit;
}

require_once __DIR__ . "/../Model/Student.php";


$field = textInput($_GET, "field");

$value = textInput($_GET, "value");


if (
    $value === "" ||
    strlen($value) > 50 ||
    !in_array($field, ["id", "username"], true)
) {

    http_response_code(400);

    echo json_encode([
        "error" => "Invalid request."
    ]);

    exit;
}

if ($field === "id") {

    $exists = studentIdExists($value);

} else {

    $exists = usernameExists($value);

}


echo json_encode([
    "exists" => $exists
]);

exit;

?>
