
<?php
 include '../includes/header.php';
$project = "ToDo App"; 


if (isset($_SESSION['user']['access'][$project]) && 
    $_SESSION['user']['access'][$project] === 'Approved') {
 
?>

<style>
     table {
    border-collapse: collapse;
    width: 60%;
    margin-top: 1 0px;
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
    text-align: center;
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
  <!-- Content Header (Page header) -->
  <section class="content-header" style="margin-bottom: 20px; padding-top:20px">
        <h1>
            Task List
            <small>Control panel</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="/todo-copy/includes/content.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Task List</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="box box-default">
            <div class="box-header with-border">
                <h3 class="box-title" style="font-size: 25px;">Task List</h3>

                <div class="box-tools pull-right">

                    <button type="button" class="btn btn-success" onclick="ShowAllTask()" id="switcher">Show All</button>
                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">

                <div class="row mb-3">
                    <div class="col-sm-8">
                        <div class="form-group">

                            <input style="margin-top: 10px;" type="text" id="task_name" class="form-control" placeholder="task Name">
                            <span id="msg" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group col-sm-3 ">
                        <button style="margin-top: 10px;" class="btn btn-success" id="create">Create</button>
                    </div>
                </div>
   
<table class="table table-bordered table-hover ">
      <thead class="table ">
        <tr>
          <th>Sr.No#</th>
          <th>Task Name</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="Taskcontainer">
        <?php
        // session_start();
        include 'connection.php';
        $table=$_SESSION['user']['tbl_name'];
        $count = 1;
        $sql = "SELECT * FROM $table WHERE status = '1'";
        $query = mysqli_query($conn, $sql);

        if (mysqli_num_rows($query) > 0) {
          while ($data = mysqli_fetch_assoc($query)) {
            echo "<tr id='row_{$count}'>
                                        <td>{$count}</td>
                                        <td>{$data['name']}</td>
                                        <td><span class='badge bg-yellow'>Pending</span></td>
                                        <td>
                                            <input type='checkbox' onclick=\"changeStatus('{$data['name']}', {$count})\">
                                        </td>
                                      </tr>";
            $count++;
          }
        } else {
          echo "<tr><td colspan='4' class='text-center text-muted'>No pending tasks</td></tr>";
        }
        ?>
      </tbody>
    </table>
    
</div>
</div>
</section>
</div>
<?php include '../includes/footer.php' ?>

<?php } else { ?>
  <script>
    alert(" Access denied for <?php echo $project; ?>");
    window.location.href = "dashboard.php"; 
  </script>
<?php } ?>


