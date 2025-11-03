<?php 
session_start();
include 'connection.php';
$table=$_SESSION['user']['tbl_name'];
if(isset($_POST['task_name'])){
    $task_name=mysqli_real_escape_string($conn,$_POST['task_name']);

    $sql="UPDATE $table SET status=2 WHERE name='$task_name'";
    $result=mysqli_query($conn,$sql);
    if($result){
        echo "1";
    }
    else{
        echo "0";
    }
}
else{
    echo "0";
}


?>