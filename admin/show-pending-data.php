<?php
session_start();
include 'connection.php';
$table=$_SESSION['user']['tbl_name'];
$str = '';
$sql = "SELECT * FROM $table where status='1'" ;
$query = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($query)) {
    $str .= "
        <tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td><span class='badge " . ($row['status'] == 1 ? 'bg-yellow' : 'bg-green') . "'>". ($row['status'] == 1 ? 'pending' : 'completed') . "</span></td>
             <td>
                                          <input type='checkbox' onclick='changeStatus(\"{$row['name']}\",{$row['id']})'>
                                          <tr>";
}
echo $str;
?>