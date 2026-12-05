<?php 
session_start();
include 'connect.php';


if (isset($_POST['signUp'])) {

    $full_name = $_POST['full_name'];
    $email     = $_POST['email'];
    $role      = $_POST['role'];
    
    $password  = md5($_POST['password']); 

    //CHECK EMAIL
    $checkEmail = $conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $emailResult = $checkEmail->get_result();

    if ($emailResult->num_rows > 0) {
        echo "<script>alert('Email already exists!'); window.location='loginsignup.php';</script>";
        exit();
    }

    //INSERT USER 
$provider = "local";

$insert = $conn->prepare("INSERT INTO users (full_name, email, password, role, provider)
                          VALUES (?, ?, ?, ?, ?)");
$insert->bind_param("sssss", $full_name, $email, $password, $role, $provider);

if ($insert->execute()) {
    echo "<script>alert('Registration successful!'); window.location='loginsignup.php';</script>";
    exit();
} else {
    echo "Database Error: " . $conn->error;
}
}



//LOGIN PROCESS
if (isset($_POST['signIn'])) {

    $email    = trim($_POST['email']);
    $password = md5(trim($_POST['password']));

    $sql = $conn->prepare("SELECT * FROM users WHERE email=? AND password=? LIMIT 1");
    $sql->bind_param("ss", $email, $password);
    $sql->execute();
    $result = $sql->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        $_SESSION['user_id'] = $user["user_id"];
        $_SESSION['email']   = $user["email"];
        $_SESSION['name']    = $user["full_name"];
        $_SESSION['role']    = $user["role"];

        //REDIRECT
        if ($user['role'] === 'admin') {
            header("Location: ../portal/admin.php");
            exit;

        } elseif ($user['role'] === 'faculty') {
            header("Location: ../portal/faculty.php");
            exit;

        } else {
            header("Location: ../portal/student.php");
            exit;
        }

    } else {
        echo "<script>alert('Incorrect Email or Password!'); window.location='loginsignup.php';</script>";
        exit();
    }
}
?>
