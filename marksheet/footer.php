<!-- modal for add student -->
<div class="modal" tabindex="-1" id="student">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Student</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="p-3" id="registerStudent">
          <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
          </div>

          <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name" required>
          </div>

          <button type="button" id="submitStudent" class="btn btn-primary w-100">Submit</button>
        </form>

      </div>

    </div>
  </div>
</div>


<!-- 
modal for add course -->
<div class="modal" tabindex="-1" id="course">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Course</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="p-3">
          <div class="mb-3">
            <label for="email" class="form-label">Enter Course Name</label>
            <input type="text" class="form-control" id="course1" name="course" placeholder="Enter your course">
          </div>

          <button type="button" id="addCourse" class="btn btn-primary w-100">Submit</button>
        </form>

      </div>

    </div>
  </div>
</div>



<?php

include 'conn.php';
$sql = "SELECT * FROM students";
$query = mysqli_query($conn, $sql);

$sql1 = "SELECT * FROM course";
$query1 = mysqli_query($conn, $sql1);


?>
<!--   add marks modal -->
<div class="modal" tabindex="-1" id="mark">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Marks</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="p-3">
          <div class="mb-3">
            <label for="email" class="form-label">Student</label>
            <select name="student_id" id="student_id" class="form-select" required>
              <option value="">Select Student</option>
              <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                <option value="<?php echo $row['id']; ?>">
                  <?php echo $row['name']; ?>
                </option>
              <?php } ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Course</label>
            <select name="course_id" id="course_id" class="form-select" required>
              <option value="">Select Course</option>
              <?php while ($row1 = mysqli_fetch_assoc($query1)) { ?>
                <option value="<?php echo $row1['id']; ?>">
                  <?php echo $row1['name']; ?>
                </option>
              <?php } ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Enter score</label>
            <input type="number" class="form-control" name="score" id="score" placeholder="Enter score" required>
          </div>

          <button type="button" id="mark1" class="btn btn-primary w-100">Submit</button>
        </form>

      </div>

    </div>
  </div>
</div>


<!-- Footer Start -->
<footer class="footer bg-light text-dark pt-4 pb-3 shadow-sm mt-auto">
  <div class="container">
    <div class="row align-items-center text-center text-md-start">

      <!-- Left Section -->
      <div class="col-md-6 mb-3 mb-md-0">
        <h5 class="fw-bold text-primary mb-1">Marksheet Generator</h5>
        <p class="mb-0 text-secondary">
          Easily manage students, courses, and marks with one simple tool.
        </p>
      </div>

      <!-- Right Section -->
      <div class="col-md-6 text-center text-md-end">
        <a href="#" class="text-decoration-none text-dark me-3">Privacy Policy</a>
        <a href="#" class="text-decoration-none text-dark me-3">Terms</a>
        <a href="#" class="text-decoration-none text-dark">Contact</a>
      </div>
    </div>

    <hr class="my-3">

    <!-- Bottom Section -->
    <div class="row">
      <div class="col text-center">
        <p class="mb-0 text-secondary">
          &copy; <?php echo date("Y"); ?> <span class="fw-semibold text-primary">Marksheet Generator</span>. All Rights Reserved.
        </p>
      </div>
    </div>
  </div>
</footer>

<style>
  /* Footer Always Bottom Fix */
  html,
  body {
    height: 100%;
  }

  body {
    display: flex;
    flex-direction: column;
  }

  .footer {
    margin-top: auto;
  }

  .footer a:hover {
    color: #0d6efd !important;
  }

  .footer h5 {
    letter-spacing: 0.5px;
  }
</style>
<!-- Footer End -->








<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<script src="custom.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>