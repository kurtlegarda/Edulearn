<?php
session_start();
require_once "../connect.php";

if (!isset($_SESSION['oauth_email'])) {
    header("Location: ../loginsignup.php");
    exit;
}

$firstName   = $_SESSION['oauth_first'] ?? "";
$lastName    = $_SESSION['oauth_last'] ?? "";
$email       = $_SESSION['oauth_email'];
$provider    = $_SESSION['oauth_provider'];
$provider_id = $_SESSION['oauth_provider_id'];

$full_name = trim("$firstName $lastName");

// PROCESS SAVE
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $role = $_POST['role'];

    $sql = "INSERT INTO users 
            (full_name, email, password, role, provider, provider_id)
            VALUES (?, ?, '', ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss",
        $full_name,
        $email,
        $role,
        $provider,
        $provider_id
    );

    if ($stmt->execute()) {

        $_SESSION['user_id'] = $conn->insert_id;
        $_SESSION['email']   = $email;
        $_SESSION['name']    = $full_name;
        $_SESSION['role']    = $role;

        if ($role === "admin") {
            header("Location: ../../portal/admin.php");
        } elseif ($role === "faculty") {
            header("Location: ../../portal/faculty.php");
        } else {
            header("Location: ../../portal/student.php");
        }
        exit;

    } else {
        echo "<script>alert('Database Error: " . addslashes($conn->error) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Complete Your Profile</title>

<link rel="stylesheet" href="../../assets/css/login.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>
.select-role {
    width: 100%;
    padding: 10px 10px 10px 30px;
    font-size: 15px;
    border: none;
    border-bottom: 2px solid #ccc;
    background: transparent;
    color: #333;
    appearance: none;
}
.select-role:focus {
    border-bottom-color: #d92525;
    outline: none;
}
.select-role + label {
    top: -12px !important;
    font-size: 13px !important;
    color: #d92525 !important;
}
</style>

</head>
<body>

<div class="container">

    <h2 class="form-title">Complete Your Profile</h2>

    <p style="text-align:center; color:#555; margin-bottom:1.2rem;">
        Welcome, <strong><?php echo htmlspecialchars($full_name); ?></strong><br>
        Please provide the remaining details.
    </p>

    <form method="POST">

        <div class="input-group">
            <i class="fa-solid fa-users"></i>
            <select name="role" required class="select-role">
                <option value="" disabled selected>Select Role</option>
                <option value="student">Student</option>
                <option value="faculty">Faculty / Teacher</option>
            </select>
            <label>Role</label>
        </div>

        <button type="submit" class="btn">Finish Registration</button>

    </form>
</div>

</body>
</html>
