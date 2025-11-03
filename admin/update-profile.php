<?php

// echo "<pre>";
// print_r($_FILES);
// echo "</pre>";
// echo "<pre>";
// print_r($_SERVER);
// echo "</pre>";
// exit;

session_start();
include 'connection.php';

$id    = $_POST['id'];
$name  = $_POST['name'];
$email = $_POST['email'];

$img = "";
$sql="";

$sql .= "UPDATE users SET name= '$name' , email= '$email'" ;
$_SESSION['user']['name'] = $name;


// File upload check
if (isset($_FILES['pic'])){
    $target_dir = "../assets/profile/";
    $file_name  = basename($_FILES['pic']['name']);  // original naam
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES['pic']['tmp_name'], $target_file)) {
        $img = $file_name; 
    }
    $_SESSION['user']['img'] = $img;
    $sql .= ", img='$img' ";
}
    $sql .= "where id={$id}";



// echo $sql;
// exit;

$redirect=$_SERVER['HTTP_REFERER'];
if (mysqli_query($conn, $sql)) {
    header("location:$redirect");

} else {
    echo "Error: " . mysqli_error($conn);
}
?>
