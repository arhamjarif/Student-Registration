<?php
require_once __DIR__ . "/Database.php";

// Returns the account (name, id_number, password hash, role) if the password is right, otherwise null
function authenticateStudent($studentID, $password) {
    global $conn;
    $stmt = $conn->prepare("SELECT name, id_number, password, role FROM credentials WHERE id_number = ?");
    if (!$stmt) { return null; }
    $stmt->bind_param("s", $studentID);
    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }
    $result = $stmt->get_result();
    $account = $result ? $result->fetch_assoc() : null;
    $stmt->close();
    if ($account && password_verify($password, $account["password"])) {
        return $account;
    }
    return null;
}
