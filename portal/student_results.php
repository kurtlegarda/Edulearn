<?php
session_start();
require_once 'includes/db.php';

  if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    die("Access denied: No active session.");
}

if ($_SESSION['role'] !== 'student') {
    die("Access denied: Students only.");
}


$studentId = (int)$_SESSION['user_id'];
$examId    = isset($_GET['exam_id']) ? (int)$_GET['exam_id'] : 0;

if ($examId <= 0) {
    die("Invalid exam.");
}

//EXAM INFO
$stmt = $conn->prepare("
    SELECT e.exam_id, e.exam_title, s.subject_name
    FROM exams e
    JOIN subjects s ON s.subject_id = e.subject_id
    WHERE e.exam_id = ?
");
$stmt->bind_param("i", $examId);
$stmt->execute();
$res  = $stmt->get_result();
$exam = $res->fetch_assoc();
$stmt->close();

if (!$exam) {
    die("Exam not found.");
}

//FIND LATEST ATTEMPT FOR THIS STUDENT + EXAM
$stmt = $conn->prepare("
    SELECT *
    FROM exam_attempts
    WHERE exam_id = ? AND student_id = ?
    ORDER BY attempt_id DESC
    LIMIT 1
");
$stmt->bind_param("ii", $examId, $studentId);
$stmt->execute();
$res     = $stmt->get_result();
$attempt = $res->fetch_assoc();
$stmt->close();

if (!$attempt) {
    die("No attempt found for this exam.");
}

$attemptId   = (int)$attempt['attempt_id'];
$totalScore  = (int)$attempt['score'];
$attemptStat = $attempt['status'];

//TOTAL POSSIBLE POINTS
$stmt = $conn->prepare("
    SELECT COALESCE(SUM(points),0) AS total_points
    FROM questions
    WHERE exam_id = ?
");
$stmt->bind_param("i", $examId);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
$stmt->close();

$totalPoints = (int)($r['total_points'] ?? 0);

//QUESTIONS + ANSWERS
$stmt = $conn->prepare("
    SELECT
        q.question_id,
        q.question_text,
        q.question_type,
        q.points,
        q.tf_correct,
        q.iden_answer,
        q.essay_sample,
        ea.answer_text,
        ea.is_correct,
        ea.points_awarded,
        mc.option_text AS correct_mcq
    FROM questions q
    LEFT JOIN exam_answers ea
        ON ea.question_id = q.question_id
       AND ea.attempt_id = ?
    LEFT JOIN mcq_options mc
        ON mc.question_id = q.question_id
       AND mc.is_correct = 1
    WHERE q.exam_id = ?
    ORDER BY q.question_id ASC
");
$stmt->bind_param("ii", $attemptId, $examId);
$stmt->execute();
$res   = $stmt->get_result();
$rows  = [];
while ($row = $res->fetch_assoc()) {
    $rows[] = $row;
}
$stmt->close();

$role        = 'student';
$pageTitle   = 'Exam Result – ' . htmlspecialchars($exam['exam_title']);
$activePage  = 'student_exams';
$contentView = 'views/student_results.php';

include 'includes/layout.php';
