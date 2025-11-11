<?php 
session_start();
include '../email.php';
include 'connection.php';
$email=$_SESSION['user']['email'];
$table=$_SESSION['user']['tbl_name'];
if(isset($_POST['task_name'])){
    $task_name=mysqli_real_escape_string($conn,$_POST['task_name']);

    $sql="UPDATE $table SET status=2 WHERE name='$task_name'";
    $result=mysqli_query($conn,$sql);
    $body='<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Task Update</title>
        <style>
            body {
                margin: 0;
                padding: 0;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                background-color: #f4f4f4;
                line-height: 1.6;
            }
            .email-container {
                max-width: 600px;
                margin: 20px auto;
                background-color: #ffffff;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            }
            .header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: #ffffff;
                padding: 30px 20px;
                text-align: center;
            }
            .header h1 {
                margin: 0;
                font-size: 24px;
                font-weight: 600;
            }
            .content {
                padding: 30px 20px;
            }
            .greeting {
                font-size: 16px;
                color: #333333;
                margin-bottom: 20px;
            }
            .task-section {
                background-color: #f8f9fa;
                border-left: 4px solid #667eea;
                padding: 20px;
                margin: 20px 0;
                border-radius: 4px;
            }
            .task-title {
                font-size: 18px;
                font-weight: 600;
                color: #333333;
                margin: 0 0 15px 0;
            }
            .task-details {
                margin: 15px 0;
            }
            .detail-row {
                display: flex;
                padding: 8px 0;
                border-bottom: 1px solid #e9ecef;
            }
            .detail-row:last-child {
                border-bottom: none;
            }
            .detail-label {
                font-weight: 600;
                color: #555555;
                min-width: 120px;
            }
            .detail-value {
                color: #333333;
                flex: 1;
            }
            .status-badge {
                display: inline-block;
                padding: 4px 12px;
                border-radius: 12px;
                font-size: 12px;
                font-weight: 600;
                text-transform: uppercase;
            }
            .status-in-progress {
                background-color: #fff3cd;
                color: #856404;
            }
            .status-completed {
                background-color: #d4edda;
                color: #155724;
            }
            .status-pending {
                background-color: #d1ecf1;
                color: #0c5460;
            }
            .status-blocked {
                background-color: #f8d7da;
                color: #721c24;
            }
            .update-message {
                background-color: #ffffff;
                border: 1px solid #e9ecef;
                padding: 15px;
                margin: 20px 0;
                border-radius: 4px;
                color: #333333;
            }
            .cta-button {
                display: inline-block;
                background-color: #667eea;
                color: #ffffff;
                text-decoration: none;
                padding: 12px 30px;
                border-radius: 6px;
                margin: 20px 0;
                font-weight: 600;
            }
            .footer {
                background-color: #f8f9fa;
                padding: 20px;
                text-align: center;
                color: #666666;
                font-size: 14px;
            }
            .footer a {
                color: #667eea;
                text-decoration: none;
            }
            @media only screen and (max-width: 600px) {
                .detail-row {
                    flex-direction: column;
                }
                .detail-label {
                    margin-bottom: 5px;
                }
            }
        </style>
    </head>
    <body>
        <div class="email-container">
            <!-- Header -->
            <div class="header">
                <h1>📋 Task Completed</h1>
            </div>
    
            <!-- Content -->
            <div class="content">
                <div class="greeting">
                    Hi <strong>'.$_SESSION["user"]["name"].'  </strong>,
                </div>
    
                
    
                <!-- Task Section -->
                <div class="task-section">
                    <h2 class="task-title">Task Name: '.$_POST["task_name"].'</h2>
                    
                    <div class="task-details">
                        <div class="detail-row">
                            <span class="detail-label">Status:</span>
                            <span class="detail-value">
                                <span class="status-badge status-in-progress " >Compeleted</span>
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Completed By:</span>
                            <span class="detail-value">'.$_SESSION["user"]["name"].' </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Completion Date:</span>
                            <span class="detail-value">'.date("l, d M Y").'</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Priority:</span>
                            <span class="detail-value">[High]</span>
                        </div>
                       
                    </div>
                </div>
    
             
    
                <!-- Call to Action -->
                <center>
                    <a href="http://localhost:8080/todo/admin/todo_list.php" class="cta-button">View Task Details</a>
                </center>
    
                <p>If you have any questions or need further clarification, please do not hesitate to reach out.</p>
    
                <p>
                    Best regards,<br>
                    <strong>'.$_SESSION["user"]["name"].'</strong><br>
                    User
                </p>
            </div>
    
            <!-- Footer -->
            <div class="footer">
                <p>This is an automated task update notification.<br>
                <a href="todo_list.php">View all tasks</a> | <a href="#">Update preferences</a></p>
            </div>
        </div>
    </body>
    </html>';
            sendMail($email,"completed successfully", $body);
    if($result){
        echo "1";
    }
    else{
        echo "0";
    }
}
else{
    echo "0";
}


?>