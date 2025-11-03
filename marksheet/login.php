<?php
session_start();
$project = "Marksheet App"; 


if (isset($_SESSION['user']['access'][$project]) && 
    $_SESSION['user']['access'][$project] === 'Approved' || $_SESSION['user']['is_admin']==1 ) { ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teacher Login</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: 'Poppins', sans-serif;
    }
 

    /* Background Image */
    .bg {
      background-image: url('assets/login.jpg');
      height: 100%;
      background-position: center;
      background-size: cover;
      background-repeat: no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* Foreground Login Form */
    .login-form {
      background-color: rgba(255, 255, 255, 0.3);
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
      width: 100%;
      max-width: 400px;
      color: white;
      
    }

    .login-form h2 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: 600;
    }

    .btn-primary {
      width: 100%;
    }
  </style>
</head>
<body>

  <div class="bg">
    <div class="login-form">
      <h2>Teacher Login</h2>
      <form  >
        <div class="mb-3">
          <label for="email" class="form-label">Email address</label>
          <input type="email" class="form-control" id="login_email" name="email" placeholder="Enter your email" required>
        </div>
        <div class="mb-4">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="login_password" name="password" placeholder="Enter password" required>
        </div>
        <button type="button"  id="login" class="btn btn-primary">Login</button>
      </form>
    </div>
  </div>

<!-- Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<script src="custom.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>

<?php

} else { ?>
  <script>
    alert(" Access denied for <?php echo $project; ?>");
    window.location.href = "../admin/dashboard.php"; 
  </script>
<?php } ?>
