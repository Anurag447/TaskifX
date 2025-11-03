<?php

include 'connection.php';

$sql="Select * from users where id={$_POST['id']}";
$query=mysqli_query($conn,$sql);
if($query){
    $row = mysqli_fetch_assoc($query);  
    echo json_encode($row);     
}
else{
    echo 'false';
}