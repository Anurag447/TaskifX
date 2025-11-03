<?php
session_start();
$table=$_SESSION['user']['tbl_name'];
include 'connection.php';
$sql="DELETE  FROM $table where id='{$_GET['id']}'";
$res=mysqli_query($conn,$sql);
if($res){
    echo "1";
}
else {
    echo "false";
}