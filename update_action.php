<?php
    include "dbconnect.php";
    $id=$_POST["id"];
    $student_name=$_POST["name"];
    $gender=$_POST["gender"];
    $mark1=$_POST["mark1"];
    $mark2=$_POST["mark2"];

    $sql="UPDATE result 
    SET name='$student_name', gender='$gender', mark1='$mark1',mark2='$mark2'
    WHERE id='$id'";

        $res=$conn->query($sql);
        if($res){
            echo "Updated Successfully";
        //    header("Location:studentdata.php");
        }
        else
         echo "Data insertion failed";

?>