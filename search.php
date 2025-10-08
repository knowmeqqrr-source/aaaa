<?php
//CONTROLLER

    include 'dbh_inc.php';
    include 'user_inc.php';
    
    $keyword=$_POST['txtsid_search'];
    $search_data=new User($keyword);
    $search_data->getUser();
?> 