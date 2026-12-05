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


//LAYOUT
$role        = 'admin';
$pageTitle   = 'Manage Faculty';
$activePage  = 'faculty';
$contentView = 'views/admin_faculty.php';


//CREATE FACULTY
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_faculty'])) {

    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = trim($_POST['password'] ?? '');

    if ($full_name !== '' && $email !== '' && $password !== '') {

        $hashed = md5($password);

        $stmt = $conn->prepare("
            INSERT INTO users (full_name, email, password, role)
            VALUES (?, ?, ?, 'faculty')
        ");
        if ($stmt) {
            $stmt->bind_param("sss", $full_name, $email, $hashed);
            $stmt->execute();
            $stmt->close();
        }
    }

    header("Location: admin_faculty.php?added=1");
    exit;
}

//UPDATE FACULTY
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_edit'])) {

    $user_id   = intval($_POST['faculty_id'] ?? 0);
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = trim($_POST['password'] ?? '');

    if ($user_id > 0 && $full_name !== '' && $email !== '') {

        if ($password !== '') {
            //update with new password
            $hashed = md5($password);


            $stmt = $conn->prepare("
                UPDATE users
                   SET full_name = ?, email = ?, password = ?
                 WHERE user_id = ? AND role = 'faculty'
            ");
            if ($stmt) {
                $stmt->bind_param("sssi", $full_name, $email, $hashed, $user_id);
                $stmt->execute();
                $stmt->close();
            }
        } else {
            //update without password
            $stmt = $conn->prepare("
                UPDATE users
                   SET full_name = ?, email = ?
                 WHERE user_id = ? AND role = 'faculty'
            ");
            if ($stmt) {
                $stmt->bind_param("ssi", $full_name, $email, $user_id);
                $stmt->execute();
                $stmt->close();
            }
        }
    }

    header("Location: admin_faculty.php?updated=1");
    exit;
}

//DELETE FACULTY
if (isset($_GET['delete'])) {

    $user_id = intval($_GET['delete']);

    if ($user_id > 0) {
        $stmt = $conn->prepare("
            DELETE FROM users WHERE user_id = ? AND role = 'faculty'
        ");
        if ($stmt) {
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->close();
        }
    }

    header("Location: admin_faculty.php?deleted=1");
    exit;
}

//LOAD FACULTY LIST FOR VIEW
$facultyList = [];

$result = $conn->query("
    SELECT user_id, full_name, email
      FROM users
     WHERE role = 'faculty'
  ORDER BY created_at DESC
");

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $facultyList[] = $row;
    }
}

include 'includes/layout.php';
