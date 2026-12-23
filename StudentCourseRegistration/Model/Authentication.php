<?php

require_once __DIR__ . "/Database.php";


function authenticateStudent($username, $password) {

    global $conn;

    $stmt = $conn->prepare(
        "SELECT id, student_id, name, username,
         email, password_hash, role, department
         FROM students
         WHERE username = ?"
    );

    if (!$stmt) {
        return null;
    }

    $stmt->bind_param("s", $username);

    if (!$stmt->execute()) {

        $stmt->close();

        return null;

    }

    $result = $stmt->get_result();

    $account = $result
        ? $result->fetch_assoc()
        : null;

    $stmt->close();


    if (
        $account &&
        password_verify(
            $password,
            $account["password_hash"]
        )
    ) {

        return $account;

    }

    return null;

}

?>
