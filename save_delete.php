<?php
    include 'dbh_inc.php';
    include 'update_delete_inc.php';

//CONTROLLER
    if(isset($_POST['save'])){
        $sid=$_POST['txtsid'];
        $lname=$_POST['txtlname'];
        $fname=$_POST['txtfname'];  
        //object
        $save_data=new User($sid,$lname,$fname);
        $save_data->updateUser();
    }

    if(isset($_POST['delete'])){
        $sid=$_POST['txtsid'];
        $lname=$_POST['txtlname'];
        $fname=$_POST['txtfname']; 
        $save_data=new User($sid,$lname,$fname);
        $save_data->deleteUser(); 
    }
?>