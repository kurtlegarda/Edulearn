<?php
session_start();

require_once 'includes/db.php';

//Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    die("Access denied: No active session.");
}

//Check if user is allowed to access this page
if ($_SESSION['role'] !== 'admin') {
    die("Access denied: Admin only.");
}


$role        = "admin";
$pageTitle   = "Subject Management";
$activePage  = "subjects";
$contentView = "views/admin_subjects.php";

//ADD NEW SUBJECT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_subject'])) {
    $name = trim($_POST['subject_name'] ?? '');
    $code = trim($_POST['subject_code'] ?? '');

    if ($name !== "" && $code !== "") {
        $stmt = $conn->prepare("
            INSERT INTO subjects (subject_name, subject_code)
            VALUES (?, ?)
        ");
        if ($stmt) {
            $stmt->bind_param("ss", $name, $code);
            $stmt->execute();
            $stmt->close();
        }
    }

    header("Location: admin_subjects.php?added=1");
    exit;
}

//DELETE SUBJECT
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    if ($id > 0) {
        //Remove faculty assignment
        $conn->query("DELETE FROM faculty_subjects WHERE subject_id = {$id}");

        //Remove student assignments
        $conn->query("DELETE FROM student_subjects WHERE subject_id = {$id}");

        //Delete subject
        $stmt = $conn->prepare("DELETE FROM subjects WHERE subject_id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
        }
    }

    header("Location: admin_subjects.php?deleted=1");
    exit;
}

//ASSIGN FACULTY TO SUBJECT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_faculty'])) {

    $sub_id     = (int) ($_POST['subject_id'] ?? 0);
    $faculty_id = (int) ($_POST['faculty_id'] ?? 0);

    if ($sub_id > 0 && $faculty_id > 0) {
        //Remove previous assignment
        $stmt = $conn->prepare("DELETE FROM faculty_subjects WHERE subject_id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $sub_id);
            $stmt->execute();
            $stmt->close();
        }

        //Insert new assignment
        $stmt = $conn->prepare("
            INSERT INTO faculty_subjects (faculty_id, subject_id)
            VALUES (?, ?)
        ");
        if ($stmt) {
            $stmt->bind_param("ii", $faculty_id, $sub_id);
            $stmt->execute();
            $stmt->close();
        }
    }

    header("Location: admin_subjects.php?assigned_faculty=1");
    exit;
}

//STUDENTS TO SUBJECT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_students'])) {

    $sub_id = (int) ($_POST['subject_id'] ?? 0);
    $student_ids = $_POST['student_ids'] ?? [];

    if ($sub_id > 0) {
        //Clean IDs
        $clean = [];
        foreach ($student_ids as $sid) {
            $sid = (int) $sid;
            if ($sid > 0) $clean[] = $sid;
        }

        //Remove
        $stmt = $conn->prepare("DELETE FROM student_subjects WHERE subject_id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $sub_id);
            $stmt->execute();
            $stmt->close();
        }

        //Insert new
        if (!empty($clean)) {
            $stmt = $conn->prepare("
                INSERT INTO student_subjects (student_id, subject_id)
                VALUES (?, ?)
            ");
            if ($stmt) {
                foreach ($clean as $sid) {
                    $stmt->bind_param("ii", $sid, $sub_id);
                    $stmt->execute();
                }
                $stmt->close();
            }
        }
    }

    header("Location: admin_subjects.php?assigned_students=1");
    exit;
}

//Which subject students for editing
$currentSubjectId = isset($_GET['subject_id']) ? (int) $_GET['subject_id'] : 0;

//LOAD SUBJECT LIST
$subjects = [];

$q = "
SELECT 
    s.subject_id,
    s.subject_name,
    s.subject_code,
    u.full_name AS faculty_name,
    u.user_id   AS faculty_id,
    COUNT(ss.student_id) AS student_count
FROM subjects s
LEFT JOIN faculty_subjects fs ON fs.subject_id = s.subject_id
LEFT JOIN users u            ON u.user_id = fs.faculty_id
LEFT JOIN student_subjects ss ON ss.subject_id = s.subject_id
GROUP BY s.subject_id, s.subject_name, s.subject_code, u.full_name, u.user_id
ORDER BY s.subject_id DESC
";
$res = $conn->query($q);

if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $subjects[] = $row;
    }
}

//LOAD FACULTY LIST(dropdown)
$faculty = [];
$r = $conn->query("
    SELECT user_id, full_name
    FROM users
    WHERE role = 'faculty'
    ORDER BY full_name ASC
");

if ($r && $r->num_rows > 0) {
    while ($x = $r->fetch_assoc()) {
        $faculty[] = $x;
    }
}

//LOAD STUDENTS LIST(Assign Students)
$students = [];
$r2 = $conn->query("
    SELECT user_id, full_name, email
    FROM users
    WHERE role = 'student'
    ORDER BY full_name ASC
");

if ($r2 && $r2->num_rows > 0) {
    while ($row = $r2->fetch_assoc()) {
        $students[] = $row;
    }
}

//LOAD CURRENTLY ASSIGNED STUDENTS FOR SELECTED SUBJECT
$assignedStudentIds = [];

if ($currentSubjectId > 0) {
    $stmt = $conn->prepare("
        SELECT student_id
        FROM student_subjects
        WHERE subject_id = ?
    ");
    if ($stmt) {
        $stmt->bind_param("i", $currentSubjectId);
        $stmt->execute();
        $res3 = $stmt->get_result();
        while ($row = $res3->fetch_assoc()) {
            $assignedStudentIds[] = (int) $row['student_id'];
        }
        $stmt->close();
    }
}

include "includes/layout.php";
