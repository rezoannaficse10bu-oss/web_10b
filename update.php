<?php
    $id=$_GET['editid'];
    //echo $id;
    include "dbconnect.php";

    $sql="SELECT *FROM result where id='$id'";
    $result=$conn->query($sql);
    $data=$result->fetch_assoc();
    $gen= $data['gender'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>update</title>
</head>
<body>
    <h1>Update Data</h1>
    <form action="update_action.php" method="POST">
         <input type="hidden" name="id" value="<?php echo $data['id'];?>">
        <label for="">Name</label>
        <input type="text" name="name" value="<?php echo $data['name'];?>"> <br> <br>
        <label for="">Gender</label>
        <input type="radio" name="gender" value="male" <?php if($gen=="male") echo "checked";?>> Male 
        <input type="radio" name="gender" value="female" <?php if($gen=="female") echo "checked";?>> Female <br> <br>
        <label for="">Course 1</label>
        <input type="text" name="mark1" value="<?php echo $data['mark1'];?>"> <br><br>
        <label for="">Course 2</label>
        <input type="text" name="mark2" value="<?php echo $data['mark2'];?>"> <br><br>
        <input type="submit" value="Update">
    </form>
</body>
</html>