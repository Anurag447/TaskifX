<?php include '../includes/header.php'; ?>
<?php 
include 'connection.php';

$username = $_SESSION['user']['name'];

$requested = [];
$res = mysqli_query($conn, "SELECT project_name, status FROM access_requests WHERE username='$username'");
while ($row = mysqli_fetch_assoc($res)) {
    $requested[$row['project_name']] = $row['status'];
}

$_SESSION['user']['access'] = $requested;

?>

<style>
  table {
    border-collapse: collapse;
    width: 80%;
    background-color: #fff;
    overflow: hidden;
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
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
</style>

<div class="content-wrapper">
<section class="content">
  <div class="box-body">
    <h1 class="text-center">User List</h1>
    <table class="table table-hover table-striped text-center">
      <thead class="table bg-green">
        <tr>
          <th>Sr.No#</th>
          <th>App Name</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="Taskcontainer">
        <?php
        $projects = ["ToDo App", "Marksheet App"];
        $count = 1;
        foreach ($projects as $p) {
          echo "<tr>
                  <td>$count</td>
                  <td>$p</td>
                  <td><span class='badge bg-green'>Working</span></td>
                  <td>";
          
          if (isset($requested[$p])) {
            $status = $requested[$p];
            if ($status == 'pending') {
              echo "<button class='btn btn-warning btn-sm' disabled>Requested</button>";
            } elseif ($status == 'Approved') {
              echo "<button class='btn btn-success btn-sm' disabled>Approved</button>";
            } else {
              echo "<button class='btn btn-danger btn-sm' disabled>Rejected</button>";
            }
          } else {
            echo "<form method='POST' action='request_access.php'>
                    <input type='hidden' name='project_name' value='$p'>
                    <button type='submit' class='btn btn-primary btn-sm'>Request Access</button>
                  </form>";
          }

          echo "</td></tr>";
          $count++;
        }
        ?>
      </tbody>
    </table>
  </div>
</section>
</div>

<?php include '../includes/footer.php'; ?>
