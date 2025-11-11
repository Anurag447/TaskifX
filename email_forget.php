

<?php

include 'admin/connection.php';
if(isset($_POST['email'])){
    $sql="SELECT * FROM users where email='{$_POST['email']}'";
   $res = mysqli_query($conn,$sql);
   if(mysqli_num_rows($res)==0){
    echo "yes";
    exit;
   }
  $data= mysqli_fetch_assoc($res);


}


$otp = random_int(100000, 999999);
$sql1 = "UPDATE users SET otp=$otp WHERE email='{$_POST['email']}'";
mysqli_query($conn,$sql1);

//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require 'PHPMailer\src\PHPMailer.php';
require 'PHPMailer\src\SMTP.php';
require 'PHPMailer\src\Exception.php';

//Create an instance; passing `true` enables exceptions


$mail = new PHPMailer(true);

try {
    //Server settings
    // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'anuragk8718@gmail.com';                     //SMTP username
    $mail->Password   = 'dzzdnfntdfeekcrx';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('anuragk8718@gmail.com', 'Anurag Kumar');
    $mail->addAddress($data['email'], 'Anurag');     //Add a recipient
    // $mail->addAddress('ellen@example.com');               //Name is optional
    // $mail->addReplyTo('info@example.com', 'Information');
    // $mail->addCC('cc@example.com');
    // $mail->addBCC('bcc@example.com');

    //Attachments
    // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name
    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'OTP for Password Reset';
    $mail->Body    = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taskify - Your OTP (One-Time Password)</title>
    <!-- Style Block - Critical inline styling for email clients -->
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f4f4f7;
            font-family: Arial, sans-serif;
        }
        table {
            border-collapse: collapse;
        }
        .container {
            width: 100%;
            max-width: 600px;
        }
        .header {
            background-color: #1a73e8; /* Taskify Blue */
            padding: 30px 20px;
            color: #ffffff;
            text-align: center;
        }
        .content {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .otp-box {
            background-color: #f0f4ff; /* Light Blue Background */
            border: 1px solid #c4d7ff;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 25px 0;
        }
        .otp-code {
            font-size: 32px;
            font-weight: bold;
            color: #1a73e8; /* Taskify Blue */
            letter-spacing: 15px; /* Spacing between characters */
            display: block;
            margin: 10px 0;
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f7;">

    <!-- Main Outer Table (Background/Container) -->
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f4f4f7;">
        <tr>
            <td align="center" style="padding: 20px 0;">

                <!-- Email Content Wrapper -->
                <table role="presentation" class="container" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 600px; background-color: #ffffff; border-radius: 8px;">

                    <!-- Header Section -->
                    <tr>
                        <td align="center" class="header" style="background-color: #1a73e8; padding: 30px 20px; color: #ffffff; text-align: center; border-radius: 8px 8px 0 0;">
                            <h1 style="margin: 0; font-size: 28px; font-weight: bold;">
                                TASKIFY
                            </h1>
                            <p style="margin: 5px 0 0 0; font-size: 16px; opacity: 0.8;">
                                Password Reset
                            </p>
                        </td>
                    </tr>

                    <!-- Body Content Section -->
                    <tr>
                        <td class="content" style="background-color: #ffffff; padding: 40px 30px; border-radius: 0 0 8px 8px;">

                            <h2 style="font-size: 20px; color: #333333; margin-top: 0; margin-bottom: 20px;">
                                Your One-Time Password (OTP)
                            </h2>

                            <!-- User Greeting -->
                            <p style="font-size: 16px; line-height: 1.6; color: #555555; margin-bottom: 25px;">
                                Hello,' .$data['name'].'
                            </p>

                            <p style="font-size: 16px; line-height: 1.6; color: #555555; margin-bottom: 25px;">
                                You have requested a password reset on **Taskify**. To ensure your security, your One-Time Password (OTP) is provided below.
                            </p>

                            <!-- OTP Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td class="otp-box" style="background-color: #f0f4ff; border: 1px solid #c4d7ff; border-radius: 8px; padding: 20px; text-align: center; margin: 25px 0;">
                                        <p style="font-size: 14px; color: #666666; margin-top: 0; margin-bottom: 10px;">
                                            This code is valid for **10 minutes** only.
                                        </p>
                                        <!-- OTP Code (Placeholder: 123456) -->
                                        <span class="otp-code" style="font-size: 32px; font-weight: bold; color: #1a73e8; letter-spacing: 15px; display: block; margin: 10px 0;">
                                            '.$otp.'
                                        </span>
                                    </td>
                                </tr>
                            </table>

                            <p style="font-size: 16px; line-height: 1.6; color: #555555; margin-bottom: 30px;">
                                Please **do not share this OTP** with anyone. If you did not request a password reset, please ignore this email.
                            </p>

                            <!-- Footer Section -->
                            <p style="font-size: 16px; line-height: 1.6; color: #555555; margin-bottom: 0;">
                                Thank you,
                            </p>
                            <p style="font-size: 16px; line-height: 1.6; color: #1a73e8; font-weight: bold; margin-top: 5px;">
                                The Taskify Team
                            </p>

                        </td>
                    </tr>
                    
                    <!-- Copyright Footer -->
                    <tr>
                        <td class="footer" style="padding: 20px; text-align: center; font-size: 12px; color: #888888;">
                            <span style="font-size: 10px;">&copy; 2025 Taskify App. All rights reserved.</span>
                        </td>
                    </tr>

                </table>
                <!-- End Email Content Wrapper -->

            </td>
        </tr>
    </table>
    <!-- End Main Outer Table -->

</body>
</html>';
    // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
   echo "1";
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
