<?php
session_start();
include 'connection.php';
$table=$_SESSION['user']['tbl_name'];
$str = '';
$sql="SELECT * FROM $table";
$query=mysqli_query($conn,$sql);
while($row=mysqli_fetch_assoc($query)){
    $str .= '<tr   id="row_'.$row['id'].'" >
    <td>'.$row['id'].'</td>
     <td>'.$row['name'].'</td>
      <td><span class="badge '.($row['status']==1?'bg-red':'bg-green').'">'.($row['status'] == 1 ? 'pending' : 'completed').'</span></td>
           <td>
                <button type="button" class="btn btn-danger" id="delete-btn1" data-id="'.$row['id'].'"><b>X</b></button>
            </td>
    </tr>';
}
echo $str;




