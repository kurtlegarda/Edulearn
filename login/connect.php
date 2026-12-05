<?php 

$host="localhost";
$user="root";
$pass="";
$db="edulearn_db";
$conn=new mysqli($host,$user,$pass,$db);
if($conn->connect_error)
{
    echo "Failed to Connect to DB.".$conn->connect_error;
}

?>