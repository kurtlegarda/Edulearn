<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['reset_email'])) {
    header("Location: loginsignup.php");
    exit;
}

$email = $_SESSION['reset_email'];

if (isset($_POST['submit'])) {
    $code = $_POST['code'];
    $emailEscaped = $conn->real_escape_string($email);
    $codeEscaped  = $conn->real_escape_string($code);
    $now = date('Y-m-d H:i:s');

    $sql = "SELECT user_id FROM users 
            WHERE email='$emailEscaped' 
              AND reset_code='$codeEscaped' 
              AND reset_expires > '$now'
            LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        //Code is valid
        $_SESSION['can_reset'] = true;
        echo "<script>alert('Code verified. You can now reset your password.');
              window.location.href='resetpassword.php';</script>";
        exit;
    } else {
        echo "<script>alert('Invalid or expired code');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify Code</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
<div class="container">
    <p class="form-title">Verify Code</p>

    <form method="POST">
        <div class="input-group">
            <i class="fas fa-key"></i>
            <input type="text" name="code" placeholder=" " maxlength="6" required>
            <label>Enter 6-digit Code</label>
        </div>

        <button class="btn" type="submit" name="submit">Verify</button>

        <p class="recover">
            <a href="forgotpassword.php">Resend Code</a>
        </p>
    </form>
</div>

</body>
</html>
