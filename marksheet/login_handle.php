<?php

include 'conn.php';
session_start();
$email=$_POST['email'];
$password=$_POST['password'];

$sql="select * from teacher where email='{$email}' and password='{$password}'";
$query=mysqli_query($conn,$sql);
if(mysqli_num_rows($query)>0){
    $row=mysqli_fetch_assoc($query);
    $_SESSION['user']=$row;
    echo "true";
   
}
else{
    echo "false";
}



?>