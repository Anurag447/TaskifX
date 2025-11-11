<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>AdminLTE 2 | Registration Page</title>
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
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.23.0/dist/sweetalert2.min.css" rel="stylesheet">
  
  <link rel="stylesheet" href="jquery-ui.min.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <style>
    .body1 {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.7);
      z-index: 9999;
      display: none;
      justify-content: center;
      align-items: center;
    }

    /* body {
  height: 100vh;
  display: grid;
  place-items: center;
  background: black;
} */
    .circle {
      --number: 16;
      --angle: calc(360deg / var(--number));
      --hue: 160;
      --thickness: 15px;
      --length: calc(var(--thickness) * 10);
      --distance: calc(var(--thickness) * -4);
      --duration: 2s;

      grid-area: 1/1;
      width: var(--length);
      height: var(--thickness);
      border-radius: calc(var(--thickness) / 2);
      background: hsl(160, 100%, 51%);
      transform: rotate(calc(var(--index) * var(--angle))) translateY(var(--distance));
      animation: changeColor calc(var(--duration) * 1) linear infinite,
        changeOpacity var(--duration) linear infinite;
      animation-delay: calc((var(--duration) / var(--number)) * var(--index) * 0.1),
        calc((var(--duration) / var(--number)) * var(--index) * 0.5);
      mix-blend-mode: plus-lighter;
    }

    @keyframes changeColor {

      0%,
      100% {
        background: hsl(var(--hue), 100%, 51%);
      }

      50% {
        background: hsl(calc(var(--hue) + 180), 100%, 51%);
      }
    }

    @keyframes changeOpacity {

      0%,
      100% {
        opacity: 1;
      }

      /* NB : A small amount of opacity gives also good results */
      30%,
      80% {
        opacity: 0;
      }
    }
  </style>
</head>
<body class="hold-transition register-page">
<div class="body1">
      <div class="circle" style="--index: 0;"></div>
      <div class="circle" style="--index: 1;"></div>
      <div class="circle" style="--index: 2;"></div>
      <div class="circle" style="--index: 3;"></div>
      <div class="circle" style="--index: 4;"></div>
      <div class="circle" style="--index: 5;"></div>
      <div class="circle" style="--index: 6;"></div>
      <div class="circle" style="--index: 7;"></div>
      <div class="circle" style="--index: 8;"></div>
      <div class="circle" style="--index: 9;"></div>
      <div class="circle" style="--index: 10;"></div>
      <div class="circle" style="--index: 11;"></div>
      <div class="circle" style="--index: 12;"></div>
      <div class="circle" style="--index: 13;"></div>
      <div class="circle" style="--index: 14;"></div>
      <div class="circle" style="--index: 15;"></div>
    </div>
<div class="register-box">
  <!-- <div class="register-logo">
    <a href="assets/index2.html"><b>Admin</b>LTE</a>
  </div> -->

  <div class="register-box-body">
    <h3 class="login-box-msg">Register Here</h3>

    <form action="admin/register-user-confirm.php" method="post" id="myform">
      <div class="form-group has-feedback">
        <input type="text" class="form-control" placeholder="Full name" name="fullname">
        <span class="glyphicon glyphicon-user form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback">
        <input type="email" class="form-control" placeholder="Email" name="email">
        <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback">
        <input type="password" class="form-control" placeholder="Password" name="password">
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>
     
      <div class="row" >
        <div class="col-xs-12">
          <div class="checkbox icheck">
            <label style="padding-left: 22px;">
              <input type="checkbox"> I agree to the <a href="#">terms</a>
            </label>
          </div>
        </div>
      
        <!-- /.col -->
        <div class="col-xs-12">
          <button type="submit" class="btn btn-primary btn-block btn-flat" name="submit">Register</button>
        </div>
        <!-- /.col -->
      </div>
    </form>


    <a href="index.php" class="text-center">Login here</a>
  </div>
  <!-- /.form-box -->
</div>
<!-- /.register-box -->

<!-- jQuery 2.2.3 -->
<script src="assets/plugins/jQuery/jquery-2.2.3.min.js"></script>
<!-- Bootstrap 3.3.6 -->
<script src="assets/bootstrap/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="assets/plugins/iCheck/icheck.min.js"></script>
<script src="
https://cdn.jsdelivr.net/npm/sweetalert2@11.23.0/dist/sweetalert2.all.min.js
"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="jquery-ui.min.js"></script>

<script>
  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' // optional
    });

  });
  
  $('#myform').submit(function(e) {
    $('.body1').css('display', 'grid');
            e.preventDefault();
            console.log($(this));
            let status = false;
            let msg = '';
            var name = $('input[name="fullname"]');
            var email = $('input[name="email"]');
            var password = $('input[name="password"]');
            if (name.val() == null || name.val() == '' || name.val().length < 3) {
                msg += 'Please Enter valid Name.\n';
                status == false;
            } else if (email.val() == null || email.val() == '') {
                msg += 'Please Enter valid Email.\n';
                status == false;
            } else if (password.val() == null || password.val() == '' || password.val().length < 8) {
                msg += 'Please Enter valid Password.\n';
                status == false;
            } else {
                status = true;
            }



            if (status == false) {
              Swal.fire({
                            icon: "error",
                            title: "Oops...",
                            text: msg,

                        });
                        return;
            }

            $.ajax({
                type: 'post',
                url: $("#myform").attr('action'),
                data: $('#myform').serialize(),
                success: function(response) {
                    if (response.trim() == 'true') { 
                      $('.body1').css('display', 'none');
                        Swal.fire({
                            title: "Success",
                            icon: "success",
                            text: 'Registered Successfully',
                            draggable: true
                        });
                        name.val('');
                        email.val('');
                        password.val('');
                        // password.val('');
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Oops...",
                            text: response,

                        });
                    }
                },
                error: function(error) {
                    console.log(error);
                }

            });
        });
</script>
</body>
</html>
