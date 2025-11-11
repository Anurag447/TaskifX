<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        *{
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body{
            background: #f1f3f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .reset-card{
            background: #fff;
            width: 380px;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            animation: fadeIn 0.4s ease;
        }

        .reset-card h2{
            font-weight: 600;
            text-align: center;
            margin-bottom: 15px;
            color: #333;
        }

        .reset-card p{
            text-align: center;
            font-size: 14px;
            color: #666;
            margin-bottom: 25px;
        }

        .input-box{
            margin-bottom: 18px;
        }

        .input-box label{
            font-weight: 500;
            margin-bottom: 6px;
            display: block;
            color: #333;
        }

        .input-box input{
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            outline: none;
            font-size: 14px;
        }

        .input-box input:focus{
            border-color: #007bff;
        }

        button{
            width: 100%;
            background: #007bff;
            padding: 12px;
            border-radius: 6px;
            color: #fff;
            border: none;
            outline: none;
            cursor: pointer;
            font-size: 15px;
            font-weight: 500;
            transition: 0.2s ease-in-out;
        }

        button:hover{
            background: #0056c7;
        }

        @keyframes fadeIn{
            from {opacity: 0; transform: translateY(20px);}
            to   {opacity: 1; transform: translateY(0);}
        }
    </style>

</head>

<body>

<div class="reset-card">
    <h2>Reset Password</h2>
    <p>Create a new secure password</p>

    <div class="input-box">
        <label>New Password</label>
        <input type="password" id="password" placeholder="Enter new password">
    </div>

    <div class="input-box">
        <label>Confirm Password</label>
        <input type="password" id="confirm_password" placeholder="Confirm new password">
    </div>

    <button id="resetBtn">Update Password</button>
</div>


<script>
let email = "<?php echo $_GET['email']; ?>";

$("#resetBtn").click(function(e){
    e.preventDefault();

    let pass = $("#password").val().trim();
    let cpass = $("#confirm_password").val().trim();

    if(pass === "" || cpass === ""){
        Swal.fire("Required", "Please fill all fields.", "warning");
        return;
    }

    if(pass !== cpass){
        Swal.fire("Mismatch", "Passwords do not match.", "warning");
        return;
    }

    $.ajax({
        type: "POST",
        url: "update_password.php",
        data: { email: email, password: pass },
        success: function(response){
            if(response.trim() === "updated"){
                Swal.fire({
                    icon: "success",
                    title: "Password Updated!",
                    text: "You can now login.",
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "index.php";
                });
            } else {
                Swal.fire("Error", "Something went wrong.", "error");
            }
        }
    });

});
</script>

</body>
</html>
