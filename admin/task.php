<?php
session_start();
include 'connection.php';
$table=$_SESSION['user']['tbl_name'];
if($_SERVER['REQUEST_METHOD']=='POST'){
    $sql="SELECT * FROM $table where name ='{$_POST['task_name']}'";
    $query=mysqli_query($conn,$sql);
    if(mysqli_num_rows($query)==0){
        $sql="INSERT INTO $table (name)values('{$_POST['task_name']}')";
        $query=mysqli_query($conn,$sql);
        if($query){
            echo json_encode($_POST);
        }
        else{
            echo 'false';
        }
    }
    else{
        echo 'true';
    }
}


?>