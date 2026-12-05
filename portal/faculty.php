<?php
session_start();
require_once "includes/db.php";

  if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    die("Access denied.");
}

$facultyId = (int) $_SESSION['user_id'];

$role        = "faculty";
$pageTitle   = "Faculty Dashboard";
$activePage  = "dashboard";
$contentView = "views/faculty_dashboard.php";

$pageDescription = "Overview of your subjects, exams, and pending checks.";

date_default_timezone_set('Asia/Manila');
$now = date("Y-m-d H:i:s");


  //TOTAL SUBJECTS ASSIGNED
  $stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM faculty_subjects
    WHERE faculty_id = ?
");
$stmt->bind_param("i", $facultyId);
$stmt->execute();
$totalSubjects = (int)$stmt->get_result()->fetch_assoc()['total'];
$stmt->close();


  //TOTAL EXAMS CREATED
  $stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM exams
    WHERE faculty_id = ?
");
$stmt->bind_param("i", $facultyId);
$stmt->execute();
$totalExams = (int)$stmt->get_result()->fetch_assoc()['total'];
$stmt->close();


  //EXAMS NEEDING MANUAL CHECKING (COUNT)
  $stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM student_exam_answers a
    JOIN questions q ON q.question_id = a.question_id
    JOIN exams e ON e.exam_id = a.exam_id
    WHERE q.question_type = 'ESSAY'
      AND a.essay_score IS NULL
      AND e.faculty_id = ?
");
$stmt->bind_param("i", $facultyId);
$stmt->execute();
$pendingCheck = (int)$stmt->get_result()->fetch_assoc()['total'];
$stmt->close();


  //EXACT LIST OF EXAMS WITH PENDING CHECKING
  $stmt = $conn->prepare("
    SELECT DISTINCT e.exam_id, e.exam_title
    FROM student_exam_answers a
    JOIN questions q ON q.question_id = a.question_id
    JOIN exams e ON e.exam_id = a.exam_id
    WHERE q.question_type = 'ESSAY'
      AND a.essay_score IS NULL
      AND e.faculty_id = ?
");
$stmt->bind_param("i", $facultyId);
$stmt->execute();
$pendingExamList = $stmt->get_result(); 
$stmt->close();


  //UPCOMING EXAMS
  $stmt = $conn->prepare("
    SELECT exam_id, exam_title, scheduled_start
    FROM exams
    WHERE faculty_id = ?
      AND scheduled_start > ?
    ORDER BY scheduled_start ASC
    LIMIT 5
");
$stmt->bind_param("is", $facultyId, $now);
$stmt->execute();
$upcomingExams = $stmt->get_result();
$stmt->close();


include "includes/layout.php";
