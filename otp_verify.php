<?php
include "admin/connection.php";


$otp   = $_POST['otp'];

$sql = "SELECT * FROM users WHERE otp='$otp'";
$res = mysqli_query($conn, $sql);

if(mysqli_num_rows($res) > 0){
    echo "success";   
} else {
    echo "invalid";   
}
?>
