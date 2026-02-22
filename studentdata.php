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
        table{
            width:80%;
            margin:auto;
        }
        table, th, td{
            border-collapse:collapse; 
        }
         th, td{
                border: solid 1px black
                padding:15px;
                text-align:center;
            }
    </style>
</head>
<body>
        <table border="1">
            <tr>
                <th>Serial</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Mark 1</th>
                <th> Mark 2</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
            <?php
            $counter=1;
                while($data=$result->fetch_assoc())
             {
                $id=$data['id'];
             echo "<tr>";
                echo "<td>". $counter++ . "</td>";
                echo "<td>". $data['name'] . "</td>";
                echo "<td>". $data['gender'] . "</td>";
                echo "<td>". $data['mark1'] . "</td>";
                echo "<td>". $data['mark2'] . "</td>";
                echo "<td>". "<a href='update.php?editid=$id'>EDIT</a>" . "</td>";
                echo "<td>". "<a href='delete.php?delid=$id'>Delete</a>" . "</td>";
             echo "</tr>";
            }

            ?>
        </table>
</body>
</html>