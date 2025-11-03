<?php

include 'conn.php';


$stu_id = $_POST['id'];
$course_id = $_POST['course'];
$score = $_POST['score'];

$sql = "INSERT INTO marks(student,subject,score) values ('$stu_id','$course_id','$score')";
$query = mysqli_query($conn, $sql);
if ($query) {
    echo "true";
} else {
    mysqli_error($conn);
}
