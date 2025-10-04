<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php
    include("connection.php");
    echo "<br>";
    $name = $_GET['name'];  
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
    $query = "delete from employee where name = '$name'";
    $run = mysqli_query($con, $query);
    if($run){
        echo "<script>
        alert('data deleted');
        window.location.href = 'view.php';
    </script>";
    }else{
        echo "can't delete";
    }
?>
</body>
</html>