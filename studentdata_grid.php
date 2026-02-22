<?php
    include "dbconnect.php";

    $sql="SELECT *FROM result";
    $result=$conn->query($sql);
           
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
            div{
               border: solid 2px black;
               width:20%;
               margin:10px;
            }
    </style>
</head>
<body>
<h2>Student data</h2>
        <?php
            $counter=1;
            while($data=$result->fetch_assoc())
             {
                
                echo '<div>';
                    echo "<h3> Student: ".$counter."</h3>";
                    echo "<label> Name: </label>";
                    echo "<span>". $data['name'] . "</span> <br>";
                    echo "<label> Gender: </label>";
                    echo "<span>". $data['gender'] . "</span> <br>";
                    echo "<label> Mark 1: </label>";
                    echo "<span>". $data['mark1'] . "</span> <br>";
                    echo "<label> Name: </label>";
                    echo "<span>". $data['mark2'] . "</span> <br>";
                echo "</div>";
                $counter++;
            }

            ?>


</body>
</html>