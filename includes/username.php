 <div class="content-wrapper">
     <!-- Content Header (Page header) -->

     <!-- Main content -->
     <section class="content">
         <div class="container">
             <div class="col-sm-4 col-lg-3 col-md-3"></div>
             <div class="col-sm-4 col-lg-6 col-md-6">
                 <div class="box box-infomt-4">
                     <div class="box-header">
                         <h3 class="box-title">Create a username</h3>
                     </div>
                     <div class="box-body">
                         <!-- Color Picker -->
                         <div class="form-group">
                             <label>Username:</label>
                             <input type="text" value= "<?= $_SESSION['user']['id']  ?>" id="id" hidden >
                             <input type="text" class="form-control my-colorpicker1" id="username">
                             <span id="user_msg" class="text-danger"></span>
                         </div>
                         <div class="form-group">
                             <button class="btn btn-success" id="create-user" type="button">Create</button>
                         </div>
                         <!-- /.form group -->




                     </div>
                     <!-- /.box-body -->
                 </div>

             </div>
             <div class="col-sm-4 col-lg-3 col-md-3"></div>
         </div>

     </section>
     <!-- /.content -->
 </div>