<?php

require_once 'User.php';


$verifyToken = new  User;
if (isset($_GET['token'])) {
    $check = $verifyToken->verifyToken($_GET['token']);
} else if (isset($_POST['email']) and !empty($_POST['email'])) {
    $check = $verifyToken->getUser($_POST['email']);
    // $_POST['email'] = '';
}

$done="";
if(isset($_POST['ok'])){
$done.=$verifyToken->updatePassword($_POST['email'],$_POST['password'],$_POST['cpassword']);

}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-gap {
            padding-top: 70px;
        }
    </style>
</head>

<body>
    <div class="form-gap"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-4 col-md-offset-4">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <div class="text-center">
                            <h3><i class="fa fa-lock fa-4x"></i></h3>
                            <h2 class="text-center">Change Password</h2>

                            <div class="panel-body">
                                <?php if ($check == true) { ?>
                                    <form id="register-form" role="form" autocomplete="off" class="form" method="post" action="">

                                        <div class="form-group">
                                            <div class="input-group">
                                                <!-- <span class="input-group-addon"><i class="glyphicon glyphicon-envelope color-blue"></i></span> -->
                                                 <p>
                                                    <?php
                                                    if($done=='yes'){
                                                        echo "<p style='color:green;'>Password Updated Successfully</p>";
                                                    }
                                                
                                                    else if($done=='no'){
                                                        echo "<p style='color:red;'>password and confirm password not matching</p>";
                                                    }
                                                    ?>
                                                 </p>
                                                <input id="email" name="email" placeholder="email address" class="form-control" type="hidden" value="<?php echo $_SESSION['userEmail'] ?>" >
                                            </div>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="glyphicon glyphicon-key color-blue"></i></span>
                                                <input id="password" name="password" placeholder="New Password" class="form-control" type="password" >
                                            </div>
                                            <div class="input-group" style="margin-top:8px !important;">
                                                <span class="input-group-addon"><i class="glyphicon glyphicon-key color-blue"></i></span>
                                                <input id="password" name="cpassword" placeholder="Confirm Password" class="form-control" type="password" value="">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <input name="ok" class="btn btn-lg btn-primary btn-block" value="Reset Password" type="submit">
                                        </div>

                                        <input type="hidden" class="hide" name="token" id="token" value="">
                                    </form>
                                <?php } else { ?>
                                    <h3>
                                        <?= $_SESSION['error'] ?>
                                    </h3>
                                    <form id="register-form" role="form" autocomplete="off" class="form" method="post" >

                                        <div class="form-group">
                                            <div class="input-group">
                                                <!-- <span class="input-group-addon"><i class="glyphicon glyphicon-envelope color-blue"></i></span> -->
                                                <input id="email" name="email" placeholder="email address" class="form-control" type="hidden" value="">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <input name="recover-submit" class="btn btn-lg btn-primary btn-block" value="Try Again" type="submit">
                                        </div>

                                        <input type="hidden" class="hide" name="token" id="token" value="">
                                    </form>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>