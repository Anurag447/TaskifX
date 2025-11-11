<?php
include "admin/connection.php";

$email = $_POST['email'];
$password = $_POST['password'];

$hashedPass = password_hash($password, PASSWORD_BCRYPT);

$sql = "UPDATE users SET password='$hashedPass' WHERE email='$email'";

if(mysqli_query($conn, $sql)){
    echo "updated";
} else {
    echo "error";
}
?>
