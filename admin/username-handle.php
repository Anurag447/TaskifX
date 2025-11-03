<?php
session_start();
include 'connection.php';

$sql = "select username from users where username='{$_POST['username']}'";
$query = mysqli_query($conn, $sql);
if (mysqli_num_rows($query) > 0) {
    echo '1';
    return;
}
$id = $_POST['id'];
$sql = "UPDATE users set username='{$_POST['username']}' where id='{$id}'";
$query = mysqli_query($conn, $sql);
if ($query) {
    $tbl_name = 'tasks_' . $_POST['username'];
    $sql = "CREATE TABLE  $tbl_name (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `status` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
)";
  $tbl_query = mysqli_query($conn, $sql);
  if ($tbl_query) {
      $_SESSION['user']['username'] = $_POST['username'];
      $_SESSION['user']['tbl_name'] = !empty($_SESSION['user']['name']) ? 'tasks_' . $_SESSION['user']['username'] : '';
      echo "2";
  } else {
      echo 'error';
  }
}
else {
    echo false;
}
