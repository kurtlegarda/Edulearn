<?php
session_start();
require_once 'includes/db.php';

  if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    die("Access denied: No active session.");
}

if ($_SESSION['role'] !== 'faculty') {
    die("Access denied: Faculty only.");
}

$facultyId = (int)$_SESSION['user_id'];

//Load exams for this faculty + number of students who answered
$stmt = $conn->prepare("
    SELECT 
        e.exam_id,
        e.exam_title,
        e.status,
        s.subject_name,
        COUNT(DISTINCT sea.student_id) AS students_taken
    FROM exams e
    JOIN subjects s ON s.subject_id = e.subject_id
    LEFT JOIN student_exam_answers sea
        ON sea.exam_id = e.exam_id
    WHERE e.faculty_id = ?
    GROUP BY e.exam_id, e.exam_title, e.status, s.subject_name
    ORDER BY s.subject_name ASC, e.exam_title ASC
");
$stmt->bind_param("i", $facultyId);
$stmt->execute();
$res   = $stmt->get_result();
$exams = [];
while ($row = $res->fetch_assoc()) {
    $exams[] = $row;
}
$stmt->close();

$role        = 'faculty';
$pageTitle   = 'Exam Results';
$activePage  = 'results';
$contentView = 'views/faculty_results.php';

include 'includes/layout.php';
