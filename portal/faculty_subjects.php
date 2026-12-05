<?php
session_start();
require_once 'includes/db.php';

  if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    die("Access denied: No active session.");
}

if ($_SESSION['role'] !== 'faculty') {
    die("Access denied: Faculty only.");
}

$role        = 'faculty';
$pageTitle   = 'My Subjects';
$activePage  = 'subjects';
$contentView = 'views/faculty_subjects.php';

$facultyId = (int)$_SESSION['user_id'];

//LOAD SUBJECTS ASSIGNED TO THIS FACULTY
$subjects = [];

$sql = "
    SELECT 
        s.subject_id,
        s.subject_code,
        s.subject_name,
        COUNT(DISTINCT e.exam_id) AS exam_count
    FROM subjects s
    LEFT JOIN faculty_subjects fs
           ON fs.subject_id = s.subject_id
          AND fs.faculty_id = ?
    LEFT JOIN subject_allotment sa
           ON sa.subject_id = s.subject_id
          AND sa.faculty_id = ?
    LEFT JOIN exams e
           ON e.subject_id = s.subject_id
          AND e.faculty_id = ?
    WHERE fs.id IS NOT NULL
       OR sa.allotment_id IS NOT NULL
    GROUP BY s.subject_id, s.subject_code, s.subject_name
    ORDER BY s.subject_name ASC
";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("iii", $facultyId, $facultyId, $facultyId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $subjects[] = $row;
    }
    $stmt->close();
}

include 'includes/layout.php';
