<?php
//MODEL - SQL
    class User extends Dbh{
        public $search_sid1;
        public function __construct($search_sid){
            $this->search_sid1=$search_sid;
        }
        public function getUser(){
            $sql="SELECT * FROM tblStudent WHERE sid='$this->search_sid1'";
            $result=$this->connect()->query($sql);
            $numRows=$result->num_rows;
            if($numRows>0){
                while($row = $result->fetch_assoc()){
?>
            <form id="form1" name="form1" method="post" action="save_delete.php">
            <p>
                <label for="txtsid2">Student Number:</label>
                <input type="text" name="txtsid" id="txtsid2" value='<?php echo $row['sid'] ?>' >
            </p>
            <p>
                <label for="txtlname">Last Name:</label>
                <input type="text" name="txtlname" id="txtlname" value='<?php echo $row['lname'] ?>'>
            </p>
            <p>
                <label for="txtfname">First Name:</label>
                <input type="text" name="txtfname" id="txtfname" value='<?php echo $row['fname'] ?>'>
            </p>
            <p>
                <input type="submit" name="save" id="save" value="save">
                <input type="submit" name="delete" id="delete" value="delete">
            </p>
            <p>&nbsp;</p>
            </form>

<?php
                }        
         }
        }
    }

?>