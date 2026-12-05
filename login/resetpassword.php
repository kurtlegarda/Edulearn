<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['reset_email']) || !isset($_SESSION['can_reset']) || $_SESSION['can_reset'] !== true) {
    header("Location: loginsignup.php");
    exit;
}

$email = $_SESSION['reset_email'];

if (isset($_POST['submit'])) {
    $newpass = $_POST['password'];
    $newpass =md5($newpass);

    $emailEscaped = $conn->real_escape_string($email);
    $passEscaped  = $conn->real_escape_string($newpass);

    $sql = "UPDATE users 
            SET password='$passEscaped', reset_code=NULL, reset_expires=NULL
            WHERE email='$emailEscaped'";

    if ($conn->query($sql)) {
        //Clear reset session
        unset($_SESSION['reset_email']);
        unset($_SESSION['can_reset']);

        echo "<script>alert('Password updated successfully.');
              window.location.href='loginsignup.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error updating password');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
    <div class="container">
    <p class="form-title">Reset Password</p>

    <form method="POST">
        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder=" " required>
            <label>New Password</label>
        </div>

        <button class="btn" type="submit" name="submit">Update Password</button>

        <p class="recover">
            <a href="loginsignup.php">Back to Login</a>
        </p>
    </form>
    </div>
</body>
</html>