<?php
//MODEL
    class User extends Dbh{
        public $sid;
        public $lname;
        public $fname;
        public function __construct($sid,$lname,$fname){
            $this->sid=$sid;
            $this->lname=$lname;
            $this->fname=$fname;
        }
        public function updateUser(){
            $sql = "UPDATE tblStudent SET lname='$this->lname', fname='$this->fname' WHERE sid='$this->sid'";
            $result=$this->connect()->query($sql);
            if($result){
                //echo "Record updated successfully";
                echo "<script>alert('Record updated successfully'); history.back();</script>";
            } else {
                //echo "Error updating record: " ;
                echo "<script>alert('Error updating record'); history.back();</script>";
            }
        }
        public function deleteUser(){
            $sql="DELETE FROM tblStudent WHERE sid='$this->sid'";
            $result=$this->connect()->query($sql);
            if($result){
                //echo "Record deleted successfully";
                echo "<script>alert('Record deleted successfully'); history.back();</script>";
            } else {
                //echo "Error deleting record: " ;
                echo "<script>alert('Error deleting record'); history.back();</script>";
            }
        }
    }
?>