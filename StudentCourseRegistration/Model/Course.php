<?php
require_once __DIR__ . "/Database.php";

function getCourses($search = "") {

    global $conn;

    if ($search === "") {

        $result = $conn->query(
            "SELECT * FROM courses ORDER BY course_code"
        );

        if (!$result) {
            databaseError();
        }

        return $result;
    }

    $pattern = "%" . $search . "%";

    $stmt = $conn->prepare(
        "SELECT * FROM courses
         WHERE course_code LIKE ?
         OR course_name LIKE ?
         OR department LIKE ?
         ORDER BY course_code"
    );

    if (!$stmt) {
        databaseError();
    }

    $stmt->bind_param(
        "sss",
        $pattern,
        $pattern,
        $pattern
    );

    if (!$stmt->execute()) {
        databaseError();
    }

    $result = $stmt->get_result();

    if (!$result) {
        databaseError();
    }

    $stmt->close();

    return $result;
}


function getCourse($id) {

    global $conn;

    $stmt = $conn->prepare(
        "SELECT * FROM courses WHERE id = ?"
    );

    if (!$stmt) {
        databaseError();
    }

    $stmt->bind_param("i", $id);

    if (!$stmt->execute()) {
        databaseError();
    }

    $result = $stmt->get_result();

    $course = $result->fetch_assoc();

    $stmt->close();

    return $course;
}

function addCourse(
    $code,
    $name,
    $department,
    $credit,
    $seats
) {

    global $conn;

    $stmt = $conn->prepare(
        "INSERT INTO courses
         (course_code, course_name, department,
          credit, available_seats)
         VALUES (?, ?, ?, ?, ?)"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param(
        "sssii",
        $code,
        $name,
        $department,
        $credit,
        $seats
    );

    $ok = $stmt->execute();

    $stmt->close();

    return $ok;
}

function updateCourse(
    $id,
    $code,
    $name,
    $department,
    $credit,
    $seats
) {

    global $conn;

    $stmt = $conn->prepare(
        "UPDATE courses
         SET course_code = ?,
             course_name = ?,
             department = ?,
             credit = ?,
             available_seats = ?
         WHERE id = ?"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param(
        "sssiii",
        $code,
        $name,
        $department,
        $credit,
        $seats,
        $id
    );

    $ok = $stmt->execute();

    $stmt->close();

    return $ok;
}

function deleteCourse($id) {

    global $conn;

    $stmt = $conn->prepare(
        "DELETE FROM courses WHERE id = ?"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("i", $id);

    $ok = $stmt->execute();

    $stmt->close();

    return $ok;
}

function courseAlreadyRegistered(
    $studentID,
    $courseID,
    $semester
) {

    global $conn;

    $stmt = $conn->prepare(
        "SELECT id FROM registrations
         WHERE student_id = ?
         AND course_id = ?
         AND semester = ?"
    );

    if (!$stmt) {
        databaseError();
    }

    $stmt->bind_param(
        "iis",
        $studentID,
        $courseID,
        $semester
    );

    if (!$stmt->execute()) {
        databaseError();
    }

    $result = $stmt->get_result();

    $exists = $result->num_rows > 0;

    $stmt->close();

    return $exists;
}

function registerCourse(
    $studentID,
    $courseID,
    $semester,
    $section,
    $classType
) {

    global $conn;

    $conn->begin_transaction();

    try {

        $stmt = $conn->prepare(
            "UPDATE courses
             SET available_seats = available_seats - 1
             WHERE id = ? AND available_seats > 0"
        );

        if (!$stmt) {
            throw new Exception("Course update failed.");
        }

        $stmt->bind_param("i", $courseID);

        if (!$stmt->execute()) {
            throw new Exception("Course update failed.");
        }

        if ($stmt->affected_rows !== 1) {

            $stmt->close();

            $conn->rollback();

            return false;
        }

        $stmt->close();

        $stmt = $conn->prepare(
            "INSERT INTO registrations
             (student_id, course_id, semester,
              section, class_type)
             VALUES (?, ?, ?, ?, ?)"
        );

        if (!$stmt) {
            throw new Exception("Registration failed.");
        }

        $stmt->bind_param(
            "iisss",
            $studentID,
            $courseID,
            $semester,
            $section,
            $classType
        );

        if (!$stmt->execute()) {

            $stmt->close();

            throw new Exception("Registration failed.");
        }

        $stmt->close();

        $conn->commit();

        return true;

    } catch (Exception $error) {

        $conn->rollback();

        return false;

    }

}


function getRegisteredCourses($studentID) {

    global $conn;

    $stmt = $conn->prepare(
        "SELECT
            registrations.id,
            courses.course_code,
            courses.course_name,
            courses.credit,
            registrations.semester,
            registrations.section,
            registrations.class_type

         FROM registrations

         INNER JOIN courses
         ON registrations.course_id = courses.id

         WHERE registrations.student_id = ?

         ORDER BY registrations.id DESC"
    );

    if (!$stmt) {
        databaseError();
    }

    $stmt->bind_param("i", $studentID);

    if (!$stmt->execute()) {
        databaseError();
    }

    $result = $stmt->get_result();

    if (!$result) {
        databaseError();
    }

    $stmt->close();

    return $result;
}

function updateRegistration(
    $id,
    $semester,
    $section,
    $classType,
    $studentID
) {

    global $conn;

    $stmt = $conn->prepare(
        "UPDATE registrations
         SET semester = ?,
             section = ?,
             class_type = ?
         WHERE id = ? AND student_id = ?"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param(
        "sssii",
        $semester,
        $section,
        $classType,
        $id,
        $studentID
    );

    $ok = $stmt->execute();

    $stmt->close();

    return $ok;
}

function deleteRegistration($id, $studentID) {

    global $conn;

    $conn->begin_transaction();

    try {

       $stmt = $conn->prepare(
            "SELECT course_id FROM registrations
             WHERE id = ? AND student_id = ?"
        );

        if (!$stmt) {
            throw new Exception("Delete failed.");
        }

        $stmt->bind_param("ii", $id, $studentID);

        if (!$stmt->execute()) {
            throw new Exception("Delete failed.");
        }

        $result = $stmt->get_result();

        $registration = $result->fetch_assoc();

        $stmt->close();

        if (!$registration) {

            $conn->rollback();

            return false;
        }

        $courseID = $registration["course_id"];


        $stmt = $conn->prepare(
            "DELETE FROM registrations
             WHERE id = ? AND student_id = ?"
        );

        if (!$stmt) {
            throw new Exception("Delete failed.");
        }

        $stmt->bind_param("ii", $id, $studentID);

        if (!$stmt->execute()) {
            throw new Exception("Delete failed.");
        }

        $stmt->close();

        $stmt = $conn->prepare(
            "UPDATE courses
             SET available_seats = available_seats + 1
             WHERE id = ?"
        );

        if (!$stmt) {
            throw new Exception("Seat update failed.");
        }

        $stmt->bind_param("i", $courseID);

        if (!$stmt->execute()) {
            throw new Exception("Seat update failed.");
        }

        $stmt->close();

        $conn->commit();

        return true;

    } catch (Exception $error) {

        $conn->rollback();

        return false;

    }

}

?>
