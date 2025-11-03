<?php
  include '../includes/header.php';
if($_SESSION['user']['is_admin']==1){


include 'connection.php';

if (isset($_POST['action'])) {
  $id = $_POST['id'];
  $action = $_POST['action']; 
  mysqli_query($conn, "UPDATE access_requests SET status='$action' WHERE id='$id'");
 

}


$result = mysqli_query($conn, "SELECT * FROM access_requests ORDER BY request_time DESC");
?>

<style>
     table {
    border-collapse: collapse;
    width: 80%;
    /* margin-top: 80px; */
    background-color: #fff;
    overflow: hidden;
    box-shadow: 0 10px 20px rgba(0,0,0,0.2); /* floating effect */
    transition: transform 0.3s, box-shadow 0.3s;
  }

  table:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 30px rgba(0,0,0,0.3);
  }

  th, td {
    padding: 15px 20px;
    text-align: left;
    border-bottom: 1px solid #ddd;
  }

  th {
    background-color: #4CAF50;
    color: white;
  }

  tr:last-child td {
    border-bottom: none;
  }
</style>



<div class="content-wrapper">
  <div class="content"><div class="box-body">
  <h3 class=" text-center" >Requests for App</h3>

  <table class="table table-bordered table-striped bg-white shadow-sm">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Username</th>
        <th>Project</th>
        <th>Time</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if (mysqli_num_rows($result) > 0) {
        $i = 1;
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>
                  <td>{$i}</td>
                  <td>{$row['username']}</td>
                  <td>{$row['project_name']}</td>
                  <td>{$row['request_time']}</td>";

          // Status color badge
          $status = $row['status'];
          if ($status == "Approved") {
            $badge = "<span class='badge bg-green'>Approved</span>";
          } elseif ($status == "Rejected") {
            $badge = "<span class='badge bg-red'>Rejected</span>";
          } else {
            $badge = "<span class='badge bg-yellow text-dark'>Pending</span>";
          }

          echo "<td>$badge</td>";

          // Action Buttons
          echo "<td>";
          if ($status == "pending") {
            echo "<form method='POST' style='display:inline-block;'>
                    <input type='hidden' name='id' value='{$row['id']}'>
                    <input type='hidden' name='action' value='Approved'>
                    <button class='btn btn-success btn-sm'>Approve</button>
                  </form >
                  <form method='POST' style='display:inline-block; margin-left:5px;'>
                    <input type='hidden' name='id' value='{$row['id']}'>
                    <input type='hidden' name='action' value='Rejected'>
                    <button class='btn btn-danger btn-sm'>Reject</button>
                  </form>";
          } else {
            echo "<form method='POST' style='display:inline-block;'>
            <input type='hidden' name='id' value='{$row['id']}'>
            <input type='hidden' name='action' value='Approved'>
            <button class='btn btn-success btn-sm'>Approve</button>
          </form>
          <form method='POST' style='display:inline-block; margin-left:5px;'>
            <input type='hidden' name='id' value='{$row['id']}'>
            <input type='hidden' name='action' value='Rejected'>
            <button class='btn btn-danger btn-sm'>Reject</button>
          </form>";
            
          }
          echo "</td></tr>";
          $i++;
        }
      } else {
        echo "<tr><td colspan='6' class='text-center text-muted '>No access requests yet.</td></tr>";
      }
      ?>
    </tbody>
  </table>

  <div class="text-center mt-4">
    <a href="dashboard.php" class="btn btn-secondary " style="margin-top:10px;" >Back to Dashboard</a>
  </div>
</div>
  </div></div>

<?php include '../includes/footer.php'; } 

else{
  echo "<div class='content-wrapper text-center ' style='padding-top:100px;'>You Need to Admin Credential <br> <a href='dashboard.php' class='btn btn-secondary'  >Back to Dashboard</a></div>";
}

?>

