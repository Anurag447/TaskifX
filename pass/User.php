<?php
require_once 'Database.php';
require_once 'Mail.php';
session_start();
class User
{
    private $conn;
    private $table = 'users';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getUser($email = null)
    {
        if ($email == null) {
            return 'Email is required';
        }

        $sql = "SELECT * FROM $this->table where email = '$email'";
        $emailCheck =  $this->conn->query($sql);
        if (empty($emailCheck)) {
            $_SESSION['error'] = 'Email id not found in our records';
            return false;
        }
        $mail = new Mail;
        echo $mail->generateContent($email);
    }

    public function SelectAll($tableName, $condition = '')
    {
        $sql = "SELECT * FROM $tableName ";
        if (!empty($condition)) {
            $sql .=  'where ' . $condition;
        }

        $query =  $this->conn->query($sql);
        return $query->fetch_assoc();
    }
    public function verifyToken($token)
    {
        $tableName = 'reset_tokens';
        $condition = "token = '{$token}'";
        $GetToken =  $this->SelectAll($tableName, $condition);
        if (!empty($GetToken)) {
            $dateTime = strtotime($GetToken['date']);
            $currentTime = time();
            $interVal = abs($dateTime - $currentTime) / 60;
            $diffInMInutes =  $interVal / 60;
            // echo  $diffInMInutes;
            // exit;

            if ($diffInMInutes > 10) {
                $_SESSION['error'] = 'Token Expired Please Try Again later.';
                return false;
            }
            $_SESSION['userEmail'] = $GetToken['email'];
            return true;
        } else {
            $_SESSION['error'] = 'You can not use same token again.';
            return false;
        }
    }

      public function updatePassword($email,$password,$cpassword)
    {
        if ($password != $cpassword) {
           return "no";
        }
        $password = password_hash($password, PASSWORD_BCRYPT);
        

        $sql = "UPDATE $this->table SET password='$password' where email = '$email'";
        $updatecheck =  $this->conn->query($sql);
        return "yes";
       
    }
}
