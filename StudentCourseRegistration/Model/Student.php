<?php
require_once __DIR__ . "/Database.php";

function registerStudent($studentID, $name, $email, $username, $hash, $department) {

    global $conn;

    $sql = "INSERT INTO students
            (student_id, name, email, username, password_hash, department)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        databaseError();
    }

    $stmt->bind_param(
        "ssssss",
        $studentID,
        $name,
        $email,
        $username,
        $hash,
        $department
    );

    $result = $stmt->execute();
    $stmt->close();

    return $result;
}

function studentIdExists($studentID) {

    global $conn;

    $sql = "SELECT id FROM students WHERE student_id = ?";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        databaseError();
    }

    $stmt->bind_param("s", $studentID);
    $stmt->execute();

    $result = $stmt->get_result();
    $exists = ($result->num_rows > 0);

    $stmt->close();

    return $exists;
}

function usernameExists($username) {

    global $conn;

    $sql = "SELECT id FROM students WHERE username = ?";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        databaseError();
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $exists = ($result->num_rows > 0);

    $stmt->close();

    return $exists;
}

function matchingRecordExists($studentID, $username) {

    global $conn;

    $sql = "SELECT id FROM students
            WHERE student_id = ? OR username = ?";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        databaseError();
    }

    $stmt->bind_param("ss", $studentID, $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $exists = ($result->num_rows > 0);

    $stmt->close();

    return $exists;
}

function getStudents($search = "") {

    global $conn;

    $sql = "SELECT id, student_id, name, email, username, department
            FROM students
            WHERE role = 'student'
            AND (
                name LIKE ?
                OR student_id LIKE ?
                OR username LIKE ?
            )
            ORDER BY id DESC";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        databaseError();
    }

    $search = "%" . $search . "%";

    $stmt->bind_param("sss", $search, $search, $search);
    $stmt->execute();

    $result = $stmt->get_result();
    $students = $result->fetch_all(MYSQLI_ASSOC);

    $stmt->close();

    return $students;
}

function getStudent($id) {

    global $conn;
    $sql = "SELECT id, student_id, name, email, username, department, role
            FROM students
            WHERE id = ? AND role = 'student'";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        databaseError();
    }

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $student = $result->fetch_assoc();

    $stmt->close();

    return $student;
}

function updateStudent($id, $name, $studentID) {

    global $conn;

    $sql = "UPDATE students
            SET name = ?, student_id = ?
            WHERE id = ? AND role = 'student'";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        databaseError();
    }

    $stmt->bind_param("ssi", $name, $studentID, $id);

    $result = $stmt->execute();
    $stmt->close();

    return $result;
}

function deleteStudent($id) {

    global $conn;

    $sql = "DELETE FROM students
            WHERE id = ? AND role = 'student'";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        databaseError();
    }

    $stmt->bind_param("i", $id);

    $result = $stmt->execute();
    $stmt->close();

    return $result;
}

?>
