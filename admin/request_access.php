<?php
session_start();
include 'connection.php';




$username = $_SESSION['user']['name'];
$project_name = $_POST['project_name'];


$sql = "INSERT INTO access_requests (username, project_name, request_time) 
        VALUES ('$username', '$project_name', NOW())";

if (mysqli_query($conn, $sql)) {
header('location:request.php');
} else {
  echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
