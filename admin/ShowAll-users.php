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
<?php include '../includes/header.php' ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
     
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="box-body">
     <h1 class="text-center">User List</h1>
        <table class="table table-hover   table-striped text-center ">
       
            <thead class="table bg-green">
                <tr>
                    <th>Sr.No#</th>
                    <th> Name</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="Taskcontainer">
                <?php
// session_start();
                include 'connection.php';

                $sql="SELECT id, name,username,
    CASE WHEN last_activity >= NOW() - INTERVAL 5 MINUTE THEN 'Online' ELSE 'Offline' END AS status
    FROM users WHERE is_admin=0";

  

                $query = mysqli_query($conn, $sql);

                if (mysqli_num_rows($query) > 0) {
                    while ($row = mysqli_fetch_assoc($query)) {
                        echo "<tr>
                        <td>{$count}</td>
                        <td>{$row['name']}</td>";

        
                       

                
                if($row['status'] == 'Online'){
                    echo "<td style='color:green;'>● Online</td>";
                } else {
                    echo "<td style='color:red;'>● Offline</td>";
                }

                echo '<td>
                <a class="btn bg-green" href="show-user-task.php?id=' . $row['id'] . '">Show</a>
              </td>';
        

                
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
</section>
</div>

<?php include '../includes/footer.php' ?>