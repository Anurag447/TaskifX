<?php
include 'connection.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $enc_password = password_hash($password, PASSWORD_BCRYPT);
    $sql = "INSERT INTO users (name,email,password) VALUES('{$name}','{$email}','{$enc_password}')";
    $query = mysqli_query($conn, $sql);
    if ($query) {
        echo "true";
    } else {
        echo 'Failed due to ' . mysqli_error($conn);
    }
} else {
    echo 'Get not supported';
}