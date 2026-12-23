<?php
require_once __DIR__ . "/Database.php";

function databaseError() {
    http_response_code(500);
    die("Database operation failed.");
}

// Saves the student in "registered" and the name + hashed password in "credentials"
function registerStudent($name, $studentID, $email, $seats, $idCard, $hash) {
    global $conn;
    $stmt = $conn->prepare(
        "INSERT INTO registered (name, id_number, email, seats, id_card)
         VALUES (?, ?, ?, ?, ?)"
    );
    if (!$stmt) { return false; }
    $stmt->bind_param("sssis", $name, $studentID, $email, $seats, $idCard);
    $ok = $stmt->execute();
    $stmt->close();
    if (!$ok) { return false; }

    $ok = false;
    $stmt = $conn->prepare("INSERT INTO credentials (name, id_number, password) VALUES (?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sss", $name, $studentID, $hash);
        $ok = $stmt->execute();
        $stmt->close();
    }
    if (!$ok) {
        // remove the half saved student so the two tables match
        $stmt = $conn->prepare("DELETE FROM registered WHERE id_number = ?");
        $stmt->bind_param("s", $studentID);
        $stmt->execute();
        $stmt->close();
    }
    return $ok;
}

function studentIdExists($studentID) {
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM registered WHERE id_number = ?");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("s", $studentID);
    return matchingRecordExists($stmt);
}

function matchingRecordExists($stmt) {
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $exists = $result->num_rows > 0;
    $stmt->close();
    return $exists;
}

function getStudents($search = "") {
    global $conn;
    if ($search === "") {
        $result = $conn->query(
            "SELECT id, name, id_number, email, seats FROM registered ORDER BY id"
        );
        if (!$result) { databaseError(); }
        return $result;
    }
    // % before and after the word allows partial matches
    $pattern = "%" . $search . "%";
    $stmt = $conn->prepare(
        "SELECT id, name, id_number, email, seats FROM registered
         WHERE name LIKE ? OR id_number LIKE ? ORDER BY id"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("ss", $pattern, $pattern);
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $stmt->close();
    return $result;
}

function getStudent($id) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id, name, id_number, email, seats, id_card FROM registered WHERE id = ?"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();
    return $student;
}

function getStudentByIdNumber($studentID) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id, name, id_number, email, seats, id_card FROM registered WHERE id_number = ?"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("s", $studentID);
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();
    return $student;
}

function updateStudent($id, $name, $studentID, $email, $seats) {
    global $conn;
    $old = getStudent($id);
    if (!$old) { return false; }

    $stmt = $conn->prepare(
        "UPDATE registered SET name = ?, id_number = ?, email = ?, seats = ? WHERE id = ?"
    );
    if (!$stmt) { return false; }
    $stmt->bind_param("sssii", $name, $studentID, $email, $seats, $id);
    $ok = $stmt->execute();
    $stmt->close();
    if (!$ok) { return false; }

    // the login must follow the new name and student ID
    $stmt = $conn->prepare(
        "UPDATE credentials SET name = ?, id_number = ? WHERE id_number = ? AND role = 'student'"
    );
    if (!$stmt) { return false; }
    $stmt->bind_param("sss", $name, $studentID, $old["id_number"]);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function deleteStudent($id) {
    global $conn;
    $student = getStudent($id);
    if (!$student) { return false; }

    $stmt = $conn->prepare("DELETE FROM credentials WHERE id_number = ? AND role = 'student'");
    if (!$stmt) { return false; }
    $stmt->bind_param("s", $student["id_number"]);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM registered WHERE id = ?");
    if (!$stmt) { return false; }
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}
