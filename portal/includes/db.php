<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "edulearn_db";
$port = 3306;


try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("DATABASE CONNECTION FAILED (PDO): " . $e->getMessage());
}


$conn = new mysqli($host, $user, $pass, $database, $port);

if ($conn->connect_error) {
    die("DATABASE CONNECTION FAILED (MySQLi): " . $conn->connect_error);
}
?>
