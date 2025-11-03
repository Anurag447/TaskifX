<?php
include 'header.php';

function getStudents()
{
    include 'conn.php';
    $sql = 'SELECT * from students';
    $query = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($query)) {
        echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
    }
}
?>

<style>
    body {
        background: linear-gradient(135deg, #f0f4ff, #e4f5ff);
        min-height: 100vh;
    }

    .form-container {
        max-width: 550px;
        background: white;
        padding: 2rem 2.5rem;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        margin-top: 80px;
        transition: all 0.3s ease;
    }

    .form-container:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    .form-container h2 {
        font-weight: 700;
        color: #0d6efd;
        text-align: center;
        margin-bottom: 1.5rem;
    }

    label {
        font-weight: 600;
        color: #333;
    }

    select {
        border-radius: 10px !important;
        padding: 10px !important;
    }

    button {
        border-radius: 10px;
        font-size: 1.1rem;
        font-weight: 600;
        padding: 10px;
    }

    .btn-success {
        background-color: #198754;
        border: none;
        transition: 0.3s;
    }

    .btn-success:hover {
        background-color: #157347;
        transform: scale(1.02);
    }

    .info-text {
        text-align: center;
        font-size: 0.95rem;
        color: #555;
        margin-top: 1rem;
    }
    
</style>

<div class="container d-flex justify-content-center align-items-center flex-column ">
    <div class="form-container">
        <h2>🎓 Generate Marksheet</h2>
        <form action="marksheet.php" method="post">
            <div class="form-group mb-3">
                <label for="student">Choose Student</label>
                <select name="student_id" id="student" class="form-control mt-2">
                    <option value="">-- Please Choose --</option>
                    <?php getStudents(); ?>
                </select>
            </div>
            <button class="form-control btn btn-success mt-3" name="submit" type="submit">
                Generate Marksheet
            </button>
        </form>
        <p class="info-text">Select a student and click "Generate Marksheet" to view details.</p>
    </div>
</div>

<?php
include 'footer.php';
?>
