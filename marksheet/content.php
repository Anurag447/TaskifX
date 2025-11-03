<div class="container my-5">

  <!-- Hero Section -->
  <section class="text-center mb-5">
    <h1 class="fw-bold text-primary mb-3 display-5">Welcome to <span class="text-dark">Marksheet Generator</span></h1>
    <p class="text-muted fs-5 mb-4">
      Manage students, courses, and marks — all from one beautiful and efficient dashboard.
    </p>
    <div class="text-center mt-5">
    <a href="students.php" class="btn btn-outline-primary px-5 py-2 fs-5 shadow-sm">
      <i class="bi bi-file-earmark-text"></i> View All Marksheets
    </a>
  </div>
  </section>

  <!-- Dashboard Cards -->
  <section class="row g-4">
    <!-- Student Card -->
    <div class="col-md-4">
      <div class="card border-0 shadow-lg h-100 rounded-4 hover-card">
        <div class="card-body text-center p-4">
          <div class="mb-3 text-primary fs-1"><i class="bi bi-people"></i></div>
          <h5 class="fw-semibold text-dark mb-2">Manage Students</h5>
          <p class="text-secondary small mb-4">
            Add, view, and manage student details in just a few clicks.
          </p>
          <button class="btn btn-primary w-100" onclick="show()">Add Student</button>
        </div>
      </div>
    </div>

    <!-- Course Card -->
    <div class="col-md-4">
      <div class="card border-0 shadow-lg h-100 rounded-4 hover-card">
        <div class="card-body text-center p-4">
          <div class="mb-3 text-success fs-1"><i class="bi bi-journal-text"></i></div>
          <h5 class="fw-semibold text-dark mb-2">Manage Courses</h5>
          <p class="text-secondary small mb-4">
            Create and assign courses to students effortlessly.
          </p>
          <button class="btn btn-success w-100" onclick="addCourse()">Add Course</button>
        </div>
      </div>
    </div>

    <!-- Marks Card -->
    <div class="col-md-4">
      <div class="card border-0 shadow-lg h-100 rounded-4 hover-card">
        <div class="card-body text-center p-4">
          <div class="mb-3 text-danger fs-1"><i class="bi bi-bar-chart-line"></i></div>
          <h5 class="fw-semibold text-dark mb-2">Add Marks</h5>
          <p class="text-secondary small mb-4">
            Enter student scores and generate  marksheets instantly.
          </p>
          <button class="btn btn-danger w-100" onclick="addMarks()">Add Marks</button>
        </div>
      </div>
    </div>
  </section>

  <!-- Info Section -->
  <section class="mt-5 p-5 rounded-4 bg-white border shadow-sm">
    <h4 class="fw-bold mb-3 text-primary"><i class="bi bi-info-circle"></i> About This System</h4>
    <p class="text-secondary mb-3">
      The <strong>Marksheet Generator</strong> system is built to simplify student and course management.
      From registration to marksheet generation, every step is smooth and efficient.
    </p>
    <ul class="text-secondary mb-0">
      <li>🧾 Dynamic modals for quick student and course entry.</li>
      <li>💾 Real-time database integration for reliable data.</li>
      <li>📱 Fully responsive layout for all screen sizes.</li>
      <li>⚡ One-click marksheet generation with instant accuracy.</li>
    </ul>
  </section>

  <!-- CTA Button -->


</div>

<style>
  body {
    background-color: #f8f9fa;
  }

  .hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .hover-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
  }

  section {
    animation: fadeIn 0.6s ease;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>
