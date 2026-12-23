<?php
require_once __DIR__ . "/../config/config.php";

function authenticateStudent($studentID, $password) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT student_id, password FROM students WHERE student_id = ?"
    );
    if (!$stmt) { return null; }
    $stmt->bind_param("s", $studentID);
    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }
    $result  = $stmt->get_result();
    $account = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    if ($account && password_verify($password, $account["password"])) {
        return $account;
    }
    return null;
}