<?php

include '../includes/header.php';

if(empty($_SESSION['user']['username'])){ 
    include '../includes/username.php';
}
else{

    include '../includes/content.php';
}


include '../includes/footer.php';





?>