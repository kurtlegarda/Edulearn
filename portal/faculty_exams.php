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
$pageTitle   = 'Subject Exams';
$activePage  = 'subjects';
$contentView = 'views/faculty_exams.php';
$facultyId = (int)$_SESSION['user_id'];

$subjectId = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;
if ($subjectId <= 0) {
    die("No subject selected.");
}

//CREATE NEW EXAM
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_exam'])) {

    $subjectId = (int)$_POST['subject_id'];
    $title     = trim($_POST['exam_title'] ?? '');
    $desc      = trim($_POST['exam_description'] ?? '');
    $start     = !empty($_POST['scheduled_start']) ? $_POST['scheduled_start'] : null;
    $end       = !empty($_POST['scheduled_end'])   ? $_POST['scheduled_end']   : null;

    if ($title !== '') {
        $sql = "
            INSERT INTO exams
                (subject_id, faculty_id, exam_title, exam_description,
                 scheduled_start, scheduled_end, status)
            VALUES (?, ?, ?, ?, ?, ?, 'open')
        ";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param(
                "iissss",
                $subjectId,
                $facultyId,
                $title,
                $desc,
                $start,
                $end
            );
            $stmt->execute();
            $stmt->close();
        }
    }

    header("Location: faculty_exams.php?subject_id=" . $subjectId . "&created=1");
    exit;
}

//LOAD SUBJECT INFO
$subject = null;
$stmt = $conn->prepare("SELECT subject_code, subject_name FROM subjects WHERE subject_id = ?");
if ($stmt) {
    $stmt->bind_param("i", $subjectId);
    $stmt->execute();
    $res = $stmt->get_result();
    $subject = $res->fetch_assoc();
    $stmt->close();
}

//LOAD EXAMS FOR SUBJECT 
$exams = [];
$sql = "
    SELECT exam_id, exam_title, status, scheduled_start, scheduled_end
    FROM exams
    WHERE subject_id = ? AND faculty_id = ?
    ORDER BY exam_id DESC
";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("ii", $subjectId, $facultyId);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $exams[] = $row;
    }
    $stmt->close();
}

$breadcrumbs = [
    ["label" => "My Subjects", "href" => "faculty_subjects.php"],
    ["label" => $subject['subject_name']]
];

include 'includes/layout.php';
