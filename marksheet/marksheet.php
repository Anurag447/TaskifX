<?php
include 'conn.php';
include 'header.php';
if (!isset($_POST['student_id'])) {
    echo 'Invalid Access';
    exit;
}

$id = $_POST['student_id'];

function getStudent()
{
    global $id;
    include 'conn.php';
    $sql = "SELECT * FROM students WHERE id = '{$id}'";
    $student = mysqli_fetch_assoc(mysqli_query($conn, $sql));
    return $student;
}

function checkGrade($marks)
{
    $data = [];
    if ($marks >= 90) {
        $data['grade'] = 'A+';
        $data['remark'] = 'Outstanding';
    } elseif ($marks >= 80) {
        $data['grade'] = 'A';
        $data['remark'] = 'Excellent';
    } elseif ($marks >= 70) {
        $data['grade'] = 'B';
        $data['remark'] = 'Very Good';
    } elseif ($marks >= 60) {
        $data['grade'] = 'C';
        $data['remark'] = 'Good';
    } elseif ($marks >= 50) {
        $data['grade'] = 'D';
        $data['remark'] = 'Fair';
    } else {
        $data['grade'] = 'F';
        $data['remark'] = 'Needs Improvement';
    }
    return $data;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Marksheet</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
  

    .report-card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
      max-width: 1100px;
      min-width: 700px  ;
      margin: auto;
      margin-top: 50px;
      margin-bottom: 50px;
      
    }

    .header {
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: #fff;
      padding: 35px 20px;
      text-align: center;
    }

    .header h1 {
      font-weight: 700;
      font-size: 2.2rem;
      margin-bottom: 5px;
    }

    .header p {
      font-size: 1rem;
      opacity: 0.9;
    }

    .info-section {
      background: #f1f3f6;
      padding: 25px 35px;
      border-bottom: 3px solid #2a5298;
    }

    .info-row {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }

    .info-item {
      flex: 1;
      min-width: 150px;
    }

    .info-label {
      font-weight: 600;
      color: #333;
    }

    .info-value {
      display: block;
      background: #e0e7ff;
      color: #1e3c72;
      padding: 6px 12px;
      border-radius: 8px;
      font-weight: 600;
      margin-top: 5px;
    }

    .marks-table {
      padding: 30px;
    }

    .table thead {
      background: #1e3c72;
      color: #fff;
    }

    .table th {
      text-transform: uppercase;
      font-weight: 600;
      border: none;
      letter-spacing: 0.5px;
    }

    .table td {
      vertical-align: middle;
    }

    .grade-badge {
      padding: 6px 15px;
      border-radius: 20px;
      color: #fff;
      font-weight: 600;
    }

    .grade-Aplus { background: #28a745; }
    .grade-A { background: #17a2b8; }
    .grade-B { background: #ffc107; color: #000; }
    .grade-C { background: #fd7e14; }
    .grade-D { background: #dc3545; }
    .grade-F { background: #6c757d; }

    .total-row {
      background: #f8f9fa;
      font-weight: bold;
      font-size: 1.1rem;
    }

    .footer {
      background: #1e3c72;
      color: #fff;
      padding: 15px 0;
      text-align: center;
      font-size: 0.9rem;
    }

    @media (max-width: 768px) {
      .header h1 {
        font-size: 1.6rem;
      }
      .marks-table {
        padding: 15px;
      }
    }
  </style>
</head>
<body>
  <div class="report-card">
    <div class="header">
      <h1>Student Marksheet</h1>
      <p>Academic Performance Report</p>
    </div>

    <div class="info-section">
      <div class="info-row">
        <div class="info-item">
          <span class="info-label">Student Name:</span>
          <span class="info-value"><?= htmlspecialchars(getStudent()['name']) ?></span>
        </div>
        <div class="info-item">
          <span class="info-label">Class:</span>
          <span class="info-value">12-A</span>
        </div>
        <div class="info-item">
          <span class="info-label">Roll No:</span>
          <span class="info-value">3</span>
        </div>
      </div>
      <div class="info-row mt-3">
        <div class="info-item">
          <span class="info-label">G.R. No:</span>
          <span class="info-value">1125</span>
        </div>
        <div class="info-item">
          <span class="info-label">A.Y.:</span>
          <span class="info-value">2024 - 25</span>
        </div>
        <div class="info-item">
          <span class="info-label">Exam:</span>
          <span class="info-value">Final Exam</span>
        </div>
      </div>
    </div>

    <div class="marks-table">
      <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
          <thead>
            <tr>
              <th>Subject</th>
              <th>Total Marks</th>
              <th>Marks Obtained</th>
              <th>Grade</th>
              <th>Remarks</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT * FROM `marks` 
                    JOIN course ON marks.subject = course.id 
                    WHERE marks.student = '{$id}' 
                    GROUP BY marks.subject";
            $query = mysqli_query($conn, $sql);
            $total = 0;
            $count = 0;
            while ($row = mysqli_fetch_assoc($query)) {
                $total += $row['score'];
                $count++;
                $gradeData = checkGrade($row['score']);
                $gradeClass = 'grade-' . str_replace('+', 'plus', $gradeData['grade']);
            ?>
              <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td>100</td>
                <td><?= $row['score'] ?></td>
                <td><span class="grade-badge <?= $gradeClass ?>"><?= $gradeData['grade'] ?></span></td>
                <td><?= $gradeData['remark'] ?></td>
              </tr>
            <?php } ?>

            <?php if ($count > 0): ?>
              <tr class="total-row">
                <td colspan="2">Total</td>
                <td><?= $total ?></td>
                <td colspan="2">Average: <?= round($total / $count, 2) ?>%</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="footer">
      &copy; <?= date("Y") ?> Marksheet Generator | All Rights Reserved
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'footer.php' ?>