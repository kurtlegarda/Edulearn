<?php
session_start();
require_once "includes/db.php";

 if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied.");
}

$role        = "admin";
$pageTitle   = "Admin Dashboard";
$activePage  = "dashboard";
$contentView = "views/admin_dashboard.php";

 //TOTAL STUDENTS
 $q1 = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'student'");
$totalStudents = (int)$q1->fetch_assoc()['total'];

 //TOTAL FACULTY
 $q2 = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'faculty'");
$totalFaculty = (int)$q2->fetch_assoc()['total'];

 //ACTIVE EXAMS
date_default_timezone_set('Asia/Manila');
$now = date("Y-m-d H:i:s");

$q3 = $conn->query("
    SELECT COUNT(*) AS total
    FROM exams
    WHERE 
        status = 'open'
        OR ('$now' BETWEEN scheduled_start AND scheduled_end)
");
$activeExams = (int)$q3->fetch_assoc()['total'];

 //SUBJECTS WITH NO FACULTY
$q4 = $conn->query("
    SELECT COUNT(*) AS total
    FROM subjects s
    WHERE NOT EXISTS (
        SELECT 1 
        FROM faculty_subjects fs
        WHERE fs.subject_id = s.subject_id
    )
");
$subjectsNoFaculty = (int)$q4->fetch_assoc()['total'];

 //SUBJECTS WITH NO STUDENTS
$q5 = $conn->query("
    SELECT COUNT(*) AS total
    FROM subjects s
    WHERE NOT EXISTS (
        SELECT 1 
        FROM student_subjects ss
        WHERE ss.subject_id = s.subject_id
    )
");
$subjectsNoStudents = (int)$q5->fetch_assoc()['total'];

include "includes/layout.php";
