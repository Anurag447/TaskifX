<?php


include 'conn.php';
$name = $_POST['name'];
$email =  $_POST['email'];
$sql = "INSERT INTO students(name,email) values ('$name','$email')";
$query = mysqli_query($conn, $sql);
if ($query) {
    echo "true";
} else {
    mysqli_error($conn);
}
