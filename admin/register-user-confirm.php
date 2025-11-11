<?php
include 'connection.php';
include '../email.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $enc_password = password_hash($password, PASSWORD_BCRYPT);
    $sql = "INSERT INTO users (name,email,password) VALUES('{$name}','{$email}','{$enc_password}')";
    $query = mysqli_query($conn, $sql);
    $body='<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Taskify! Your Registration is Complete.</title>
    <!-- Use a style block for better readability in clients that support it, 
         but critical styles (like background colors) are also inlined below. -->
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
        .feature-box {
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #f9f9f9;
        }
        .cta-button {
            display: inline-block;
            background-color: #0b9e6b; /* Green Call-to-Action */
            color: #ffffff;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 16px;
            margin-top: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
        }
        .footer {
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #888888;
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
                            <h1 style="margin: 0; font-size: 24px; font-weight: bold;">
                                TASKIFY
                            </h1>
                            <p style="margin: 5px 0 0 0; font-size: 16px; opacity: 0.8;">
                                Your Productivity Partner
                            </p>
                        </td>
                    </tr>

                    <!-- Body Content Section -->
                    <tr>
                        <td class="content" style="background-color: #ffffff; padding: 40px 30px; border-radius: 0 0 8px 8px;">

                            <h2 style="font-size: 20px; color: #333333; margin-top: 0; margin-bottom: 20px;">
                                Registration Successful!
                            </h2>

                            <!-- User Greeting (Placeholder: Alex Johnson) -->
                            <p style="font-size: 16px; line-height: 1.6; color: #555555; margin-bottom: 25px;">
                                Hi <strong style="color: #1a73e8;">'.$name.'</strong>,
                            </p>

                            <p style="font-size: 16px; line-height: 1.6; color: #555555; margin-bottom: 25px;">
                                We are thrilled to confirm your account is now active on **Taskify**! You are all set to start using our powerful features to manage your life and academic responsibilities.
                            </p>

                            <!-- Features Section -->
                            <h3 style="font-size: 18px; color: #333333; margin-top: 0; margin-bottom: 15px; border-bottom: 2px solid #e0e0e0; padding-bottom: 8px;">
                                Explore Your New Functionalities
                            </h3>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom: 20px;">
                                <!-- Feature 1: Task Management -->
                                <tr>
                                    <td class="feature-box" style="border: 1px solid #e0e0e0; border-radius: 4px; padding: 15px; margin-bottom: 15px; background-color: #f9f9f9;">
                                        <p style="font-size: 16px; font-weight: bold; color: #1a73e8; margin-top: 0; margin-bottom: 5px;">
                                            &#9989; 1. Task Management
                                        </p>
                                        <p style="font-size: 14px; line-height: 1.5; color: #777777; margin: 0;">
                                            Keep track of all your assignments, project deadlines, and personal goals in one clean, centralized dashboard. Never miss a due date again!
                                        </p>
                                    </td>
                                </tr>
                                <!-- Feature 2: Marksheet Generator -->
                                <tr>
                                    <td class="feature-box" style="border: 1px solid #e0e0e0; border-radius: 4px; padding: 15px; background-color: #f9f9f9;">
                                        <p style="font-size: 16px; font-weight: bold; color: #1a73e8; margin-top: 0; margin-bottom: 5px;">
                                            &#128221; 2. Marksheet Generator
                                        </p>
                                        <p style="font-size: 14px; line-height: 1.5; color: #777777; margin: 0;">
                                            A powerful tool for educators! Quickly generate and manage comprehensive marksheets for your students with easy export options.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Call-to-Action Button -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td align="center" style="padding-top: 20px; padding-bottom: 30px;">
                                        <a href="http://localhost:8080/todo/" target="_blank" class="cta-button" style="display: inline-block; background-color: #0b9e6b; color: #ffffff; text-decoration: none; padding: 12px 25px; border-radius: 6px; font-weight: bold; font-size: 16px;">
                                            Start Using Taskify Now!
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            
                            <p style="font-size: 16px; line-height: 1.6; color: #555555; margin-bottom: 0;">
                                If you have any questions, please reply to this email.
                            </p>

                        </td>
                    </tr>
                    
                    <!-- Footer Section -->
                    <tr>
                        <td class="footer" style="padding: 20px; text-align: center; font-size: 12px; color: #888888;">
                            Happy productivity,<br>
                            The Taskify Team
                            <br><br>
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
    sendMail($email,"Taskify Registration Complete! Welcome, $name", $body);
    if ($query) {
        echo "true";
       
    } else {
        echo 'Failed due to ' . mysqli_error($conn);
    }
} else {
    echo 'Get not supported';
}