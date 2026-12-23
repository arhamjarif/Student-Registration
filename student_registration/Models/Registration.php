<?php
require_once __DIR__ . "/../config/config.php";

//  INSERT: registration data save 
function registerStudent($name, $studentID, $email, $dob, $gender,
 $phone, $address, $country, $department, $photo, $hash) {
 global $conn;
 $stmt = $conn->prepare(
 "INSERT INTO students
 (name, student_id, email, dob, gender, phone, address,
 country, department, photo, password)
 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
 );
 if (!$stmt) { return false; }
 $stmt->bind_param("sssssssssss", $name, $studentID, $email, $dob,
 $gender, $phone, $address, $country, $department, $photo, $hash);
 $ok = $stmt->execute();
 $stmt->close();
 return $ok;
}

//  Duplicate check 
function studentIdExists($studentID) {
 global $conn;
 $stmt = $conn->prepare("SELECT id FROM students WHERE student_id = ?");
 if (!$stmt) { databaseError(); }
 $stmt->bind_param("s", $studentID);
 return matchingRecordExists($stmt);
}

function emailExists($email) {
 global $conn;
 $stmt = $conn->prepare("SELECT id FROM students WHERE email = ?");
 if (!$stmt) { databaseError(); }
 $stmt->bind_param("s", $email);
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

function databaseError() {
 http_response_code(500);
 die("Database operation failed.");
}


function getStudents($search = "") {
 global $conn;
 if ($search === "") {
 $result = $conn->query(
 "SELECT id, name, student_id, email, dob, gender, phone,
 address, country, department, photo
 FROM students WHERE role = 'student' ORDER BY id"
 );
 if (!$result) { databaseError(); }
 return $result;
 }
 $pattern = "%" . $search . "%";
 $stmt = $conn->prepare(
 "SELECT id, name, student_id, email, dob, gender, phone,
 address, country, department, photo
 FROM students
 WHERE role = 'student' AND (name LIKE ? OR student_id LIKE ?)
 ORDER BY id"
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
 "SELECT id, name, student_id, email, dob, gender, phone,
 address, country, department, photo
 FROM students WHERE id = ?"
 );
 if (!$stmt) { databaseError(); }
 $stmt->bind_param("i", $id);
 if (!$stmt->execute()) { databaseError(); }
 $result = $stmt->get_result();
 if (!$result) { databaseError(); }
 $student = $result->fetch_assoc();
 $stmt->close();
 return $student;
}
// SELECT: login  student  info  
function getStudentByStudentId($studentID) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT name, student_id, email, dob, gender, phone, address,
                country, department, photo,role 
         FROM students WHERE student_id = ?"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("s", $studentID);
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $student = $result->fetch_assoc();
    $stmt->close();
    return $student;
}
//  COUNT: Student ID or  Email  
function countMatches($field, $value) {
    global $conn;

    if ($field === "id") {
        $stmt = $conn->prepare(
            "SELECT COUNT(*) AS total FROM students WHERE student_id LIKE ?"
        );
    } else {
        $stmt = $conn->prepare(
            "SELECT COUNT(*) AS total FROM students WHERE email LIKE ?"
        );
    }
    if (!$stmt) { databaseError(); }

    $pattern = $value . "%";
    $stmt->bind_param("s", $pattern);
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $row = $result->fetch_assoc();
    $stmt->close();
    return (int) $row["total"];
}

 
function getStudentById($id) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id, name, student_id, email, phone, address,
                country, department
         FROM students WHERE id = ? AND role = 'student'"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $student = $result->fetch_assoc();
    $stmt->close();
    return $student;
}

// Duplicate check 
function studentIdExistsForOther($studentID, $id) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id FROM students WHERE student_id = ? AND id <> ?"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("si", $studentID, $id);
    return matchingRecordExists($stmt);
}

function emailExistsForOther($email, $id) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id FROM students WHERE email = ? AND id <> ?"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("si", $email, $id);
    return matchingRecordExists($stmt);
}

//  UPDATE: student  info  
function updateStudent($id, $name, $studentID, $email, $phone,
                       $address, $country, $department) {
    global $conn;
    $stmt = $conn->prepare(
        "UPDATE students
         SET name = ?, student_id = ?, email = ?, phone = ?,
             address = ?, country = ?, department = ?
         WHERE id = ? AND role = 'student'"
    );
    if (!$stmt) { return false; }
    $stmt->bind_param("sssssssi", $name, $studentID, $email, $phone,
                      $address, $country, $department, $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

//  DELETE: student info 
function deleteStudent($id) {
    global $conn;
    $stmt = $conn->prepare(
        "DELETE FROM students WHERE id = ? AND role = 'student'"
    );
    if (!$stmt) { return false; }
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}