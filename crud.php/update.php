<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
    <?php
        include "connection.php";
         echo "<br>";
         $name =  $_GET['name']??"";
         $salary = $_GET['salary']??"";
                echo "<br>";
                echo "<br>";
    ?>
    <form action="update.php" method="post">
        <label for="Name">Name</label><br>
        <input type="text" id="name" name="name" value="<?php echo $name ?>"><br><br>
        <label for="Contact">Contact</label><br>
        <input type="number" id="salary" name="salary" value="<?php echo $salary ?>"><br><br>
        <button class="btn" id="Update" name="Update">Update</button>
    </form>

    <?php
        if(isset($_POST["Update"])){
           
            $name = $_POST["name"];
          
            $salary = $_POST["salary"];

            $query = "update mytable set name='$name',salary='$salary' where name = '$name'";
            $run = mysqli_query($con,$query);

        if($run){
                 echo "<script>
                    alert('updated');
                    window.location.href = 'view.php';       
                </script>";
                }
        else{
                echo 'Error';
            }
}

    ?>

</body>
</html>