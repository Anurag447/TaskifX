
<?php

if (!isset($_GET['id'])) {
    header('location:'.$_SERVER['HTTP_REFER']);
     exit;
 }
        
?>
<style>
     table {
    border-collapse: collapse;
    width: 80%;
    margin-top: 150px;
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
<?php include '../includes/header.php' ?>
<div class="content-wrapper">
    
<div class="col-lg-1"></div>
<div class="col-lg-10 ">
<table class="table table-hover   table-striped text-center  ">
<thead class="table bg-green">
            <tr>
               <th></th>
               <th style="font-size: 30px; text-align:center;">Task List</th>
               <th></th>

            </tr>
        </thead>
        <thead class="table bg-green">
            <tr>
                <th>Sr.No</th>
                <th> Name</th>
                <th>Status</th>

            </tr>
        </thead>
        <tbody id="Taskcontainer">

            <?php

     $id = $_GET['id'];


            include 'connection.php';
            $sql = "SELECT username FROM users where id={$id}";
            $query = mysqli_query($conn, $sql);

            if ($query) {
                $row = mysqli_fetch_assoc($query);
                $table1 = "tasks_" . $row['username'];
                $sql = "SELECT * FROM $table1";
                $query = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($query)) {
                    $status = $row['status'] == 2 ? '<span class="badge bg-green">completed</span>' : '<span class="badge bg-dark">Pending</span>';

                    echo "<tr>
        <td>$count</td>
        <td>{$row['name']}</td>
        <td>{$status}</td>

      </tr>";
                    echo "</tr>";
                    $count++;
                }
            } else {
                echo "no record found";
            }

            ?>

        </tbody>
    </table>
</div>
  


</div>

<?php include '../includes/footer.php' ?>