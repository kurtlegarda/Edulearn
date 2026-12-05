<?php
session_start();
require_once "includes/db.php";

  if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    die("Access denied.");
}

$studentId = (int) $_SESSION['user_id'];

$role        = "student";
$pageTitle   = "Student Dashboard";
$activePage  = "dashboard";
$contentView = "views/student_dashboard.php";

date_default_timezone_set('Asia/Manila');
$now = date("Y-m-d H:i:s");


  //TOTAL SUBJECTS
  $stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM student_subjects
    WHERE student_id = ?
");
$stmt->bind_param("i", $studentId);
$stmt->execute();
$totalSubjects = (int)$stmt->get_result()->fetch_assoc()['total'];
$stmt->close();


  //UPCOMING EXAMS
  $stmt = $conn->prepare("
    SELECT 
        e.exam_id,
        e.exam_title,
        e.scheduled_start,
        s.subject_name
    FROM exams e
    JOIN subjects s ON s.subject_id = e.subject_id
    JOIN student_subjects ss ON ss.subject_id = s.subject_id
    WHERE ss.student_id = ?
      AND e.scheduled_start > ?
    ORDER BY e.scheduled_start ASC
    LIMIT 5
");
$stmt->bind_param("is", $studentId, $now);
$stmt->execute();
$upcoming = $stmt->get_result();
$stmt->close();


  //RECENT RESULTS
  //computes actual score per exam.
$stmt = $conn->prepare("
    SELECT 
        e.exam_id,
        e.exam_title,
        s.subject_name,
        e.scheduled_end,
        (
            SELECT SUM(
                CASE 
                    WHEN q.question_type = 'ESSAY' THEN COALESCE(a.essay_score,0)
                    WHEN LOWER(TRIM(a.answer_text)) = LOWER(TRIM(
                        (SELECT option_text FROM question_options WHERE question_id = q.question_id AND is_correct = 1 LIMIT 1)
                    )) THEN q.points
                    ELSE 0
                END
            )
        ) AS score
    FROM exams e
    JOIN subjects s ON s.subject_id = e.subject_id
    JOIN student_subjects ss ON ss.subject_id = s.subject_id
    LEFT JOIN questions q ON q.exam_id = e.exam_id
    LEFT JOIN student_exam_answers a ON a.question_id = q.question_id AND a.student_id = ? AND a.exam_id = e.exam_id
    WHERE ss.student_id = ?
      AND e.scheduled_end < ?
    GROUP BY e.exam_id
    ORDER BY e.scheduled_end DESC
    LIMIT 5
");
$stmt->bind_param("iis", $studentId, $studentId, $now);
$stmt->execute();
$recent = $stmt->get_result();
$stmt->close();


  //AVAILABLE EXAMS COUNT
  $stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM exams e
    JOIN student_subjects ss ON ss.subject_id = e.subject_id
    WHERE ss.student_id = ?
      AND e.status = 'open'
");
$stmt->bind_param("i", $studentId);
$stmt->execute();
$availableExams = (int)$stmt->get_result()->fetch_assoc()['total'];
$stmt->close();


  //COMPLETED EXAMS COUNT
$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM (
        SELECT e.exam_id
        FROM exams e
        JOIN questions q ON q.exam_id = e.exam_id
        JOIN student_subjects ss ON ss.subject_id = e.subject_id
        LEFT JOIN student_exam_answers a 
            ON a.question_id = q.question_id 
            AND a.student_id = ?
        WHERE ss.student_id = ?
        GROUP BY e.exam_id
        HAVING COUNT(q.question_id) = COUNT(a.answer_id)
    ) AS completed_exams
");
$stmt->bind_param("ii", $studentId, $studentId);
$stmt->execute();
$completedExams = (int)$stmt->get_result()->fetch_assoc()['total'];
$stmt->close();


include "includes/layout.php";
