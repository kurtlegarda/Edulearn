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


$role = "admin";
$pageTitle = "Manage Students";
$activePage = "students";
$contentView = "views/admin_students.php";

//ADD STUDENT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {

    $full_name = trim($_POST['full_name']);
    $email     = trim($_POST['email']);
    $password  = trim($_POST['password']);

    if ($full_name !== "" && $email !== "" && $password !== "") {
        $hashed = md5($password);

        $stmt = $conn->prepare("
            INSERT INTO users (full_name, email, password, role)
            VALUES (?, ?, ?, 'student')
        ");
        $stmt->bind_param("sss", $full_name, $email, $hashed);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: admin_students.php?added=1");
    exit;
}


//UPDATE STUDENT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_student'])) {

    $student_id = intval($_POST['student_id']);
    $full_name  = trim($_POST['full_name']);
    $email      = trim($_POST['email']);
    $password   = trim($_POST['password']);

    if ($password !== "") {
        $hashed = md5($password);

        $stmt = $conn->prepare("
            UPDATE users
            SET full_name = ?, email = ?, password = ?
            WHERE user_id = ? AND role = 'student'
        ");
        $stmt->bind_param("sssi", $full_name, $email, $hashed, $student_id);
    } else {
        $stmt = $conn->prepare("
            UPDATE users
            SET full_name = ?, email = ?
            WHERE user_id = ? AND role = 'student'
        ");
        $stmt->bind_param("ssi", $full_name, $email, $student_id);
    }

    $stmt->execute();
    $stmt->close();

    header("Location: admin_students.php?updated=1");
    exit;
}


//DELETE STUDENT
if (isset($_GET['delete'])) {

    $student_id = intval($_GET['delete']);

    $stmt = $conn->prepare("
        DELETE FROM users WHERE user_id = ? AND role = 'student'
    ");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_students.php?deleted=1");
    exit;
}


//GET STUDENT LIST
$students = [];
$result = $conn->query("
    SELECT user_id, full_name, email
    FROM users
    WHERE role = 'student'
    ORDER BY created_at DESC
");

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}

include "includes/layout.php";
