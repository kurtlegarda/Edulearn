<?php
session_start();
include 'connect.php';
include 'emailconfig.php';

if (isset($_POST['submit'])) {
    $email = $_POST['email'];

    //Check if email exists
    $emailEscaped = $conn->real_escape_string($email);
    $sql = "SELECT user_id FROM users WHERE email='$emailEscaped' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        //Generate 6-digit code
        $code = random_int(100000, 999999);
        $expires = date('Y-m-d H:i:s', time() + 600); // 10 minutes 

        //Save code in DB
        $updateSql = "UPDATE users 
                      SET reset_code='$code', reset_expires='$expires' 
                      WHERE email='$emailEscaped'";

        if ($conn->query($updateSql)) {
            //Send email
            if (sendResetCode($email, $code)) {
                $_SESSION['reset_email'] = $email;
                echo "<script>alert('A reset code has been sent to your email.');
                      window.location.href='verifycode.php';</script>";
                exit;
            } else {
                echo "<script>alert('Failed to send email. Please try again.');</script>";
            }
        } else {
            echo "<script>alert('Error setting reset code.');</script>";
        }
    } else {
        echo "<script>alert('Email not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
<div class="container">
    <p class="form-title">Forgot Password</p>

    <form method="POST">
        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Email" required>
            <label for="email">Enter your Email</label>
        </div>

        <button class="btn" type="submit" name="submit">Send Reset Code</button>

        <p class="recover">
            <a href="loginsignup.php">Back to Login</a>
        </p>
    </form>
</div>

</body>
</html>
