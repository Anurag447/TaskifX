<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>AdminLTE 2 | Password Forget</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="assets/dist/css/AdminLTE.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="assets/plugins/iCheck/square/blue.css">

 <style>
    body{
        background-image: radial-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)),url('assets/logo.jpg') !important;
    }
   
 </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">

  <!-- /.login-logo -->
  <div class="login-box-body">
    <h3 class="login-box-msg">Reset Password</h3>

    <form action="" method="post">
      <div class="form-group has-feedback">
        <input type="email" class="form-control" placeholder="Email" name="email" id="email">
        <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
      </div>
      <p id="errorMsg" style="color:red; display:none;"></p>
      <div class="box form-group has-feedback"></div>
      <div class="row">
        <div class="col-xs-12">
          <button type="submit" id="addBtn" class="btn btn-primary btn-block btn-flat">Send OTP</button>
        </div>
        <!-- /.col -->
      </div>
    </form>


    <!-- /.social-auth-links -->

    <a href="#">Try another Way</a><br>
    <a href="index.php" class="text-center">Login Here</a>

  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->

<!-- jQuery 2.2.3 -->
<script src="assets/plugins/jQuery/jquery-2.2.3.min.js"></script>
<!-- Bootstrap 3.3.6 -->
<script src="assets/bootstrap/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="assets/plugins/iCheck/icheck.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

$('input[type="checkbox"], input[type="radio"]').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' // optional
    });







let step = 1;  


$("#addBtn").click(function (e) {
    e.preventDefault();

  

    if (step === 1) {

        let email = $("#email").val().trim();
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      
        if (email === "") {
            $("#errorMsg").text("Please enter your email").show();
            return;
        }

       
        if (!emailRegex.test(email)) {
            $("#errorMsg").text("Please enter a valid email").show();
            return;
        }

      
        $("#errorMsg").hide();

        $(".box").html(`
            <input type="text" id="otp" placeholder="Enter OTP" class="form-control">
        `);

        $("#addBtn").text("Verify OTP");
        $.ajax({
            type: "post",
            url: "email_forget.php",
            data: {email:email},
            success: function (response) {

                if(response.trim()=="yes"){
                                    Swal.fire({
                    icon: 'warning',
                    title: 'Warning!',
                    text: 'Enter Your Registered Mail'
                });

                }
                if(response.trim()=="1"){
                    Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Your OTP has been saved successfully.'
            });
                }
                
            }
        });

        step = 2;  
        return;
    }


    if (step === 2) {
        let otp = $("#otp").val().trim();
        let email = $("#email").val().trim();

        if (otp === "") {
            $("#errorMsg").text("Please enter OTP").show();
            return;
        }

        $("#errorMsg").hide();

        $.ajax({
            type: "post",
            url: "otp_verify",
            data: {otp:otp},
            success: function (response) {
                if(response.trim() === "success") {
                Swal.fire({
                    icon: "success",
                    title: "OTP Verified!",
                    text: "Redirecting...",
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "reset_password.php?email="+email; 
                });

                } else {

                Swal.fire({
                    icon: "warning",
                    title: "Invalid OTP!",
                    text: "Please enter the correct OTP."
                });

}
            }
        });
    }

});





  
</script>
</body>
</html>
