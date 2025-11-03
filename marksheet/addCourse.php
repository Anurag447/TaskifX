<?php

include 'conn.php';


$course = $_POST['course'];
$sql = "INSERT INTO course(name) values ('$course')";
$query = mysqli_query($conn, $sql);
if ($query) {
    echo "true";
} else {
    mysqli_error($conn);
}
