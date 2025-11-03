<?php session_start() ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  .navbar {
    background-color: #ffffff;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    padding: 0.7rem 1.5rem;
  }

  .navbar-brand {
    font-weight: 700;
    font-size: 1.3rem;
    color: #0d6efd !important;
  }

  .navbar-nav .nav-link {
    color: #333 !important;
    font-weight: 500;
    margin: 0 8px;
    padding: 8px 14px;
    border-radius: 8px;
    transition: all 0.3s ease;
  }

  .navbar-nav .nav-link:hover {
    background-color: #0d6efd;
    color: #fff !important;
  }

  .navbar-toggler {
    border: none;
  }

  .navbar-toggler:focus {
    outline: none;
    box-shadow: none;
  }

  @media (max-width: 992px) {
    .navbar-nav {
      text-align: center;
      margin-top: 10px;
    }

    .navbar-nav .nav-link {
      margin: 6px 0;
    }
  }
  .user-image{
    float: left;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  margin-right: 10px;
  margin-top: -2px;
  }
</style>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Marksheet Generator</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
  
      <li>
  <a href="#">
    <img src="../assets/profile/Profile-Image-AI.jpg" class="user-image" alt="User Image">
  </a>
      </li>
      <li class="navbar-brand" style="margin-top: -5px;" >
        <?php echo $_SESSION['user']['name']; ?>
      </li>


         
                </ul>
    </div>
  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
