<?php
include 'connection.php';
include '../email.php';
session_start();

if($_SERVER['REQUEST_METHOD']=='POST'){
$email=mysqli_real_escape_string($conn,$_POST['email']);
$password=mysqli_real_escape_string($conn,$_POST['password']);
$sql="SELECT * FROM users WHERE email='{$email}'";
$query=mysqli_query($conn,$sql);
if($query and mysqli_num_rows($query)>0){
    $row=mysqli_fetch_assoc($query);
    if(password_verify($password,$row['password'])){
        $_SESSION['user']=$row;
        if (!empty($_SESSION['user']['name'])) {
            $_SESSION['user']['tbl_name'] = 'tasks_' . $_SESSION['user']['username'];
          }
        header('location:dashboard.php');
    }
    else{
        $_SESSION['error']='Invalid Password';
        header('location:../index.php');
    }
}

else{
    $_SESSION['error']='Email Not Found';
    header('location:../index.php');

}





}

else{
    $_SESSION['error']='Please try Again';
    header('location:../index.php');

}







?>