<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" action ="insert.php" enctype="multipart/form-data">
        <label for="name">Name</label>
        <input type="text" name="name" id ="name" ><br><br>
        <label for="gender">Gender</label>
        <input type="text" name="gender" id ="gender" ><br><br>
        <label for="age">Age</label>
        <input type="number" name="age" id ="age" ><br><br>
        <label for="class">Class</label>
        <input type="number" name="class" id ="class" ><br><br>
        <label for="image">Image</label>
        <input type="file" name="image" id ="image" >
        <input type="submit" name="submit" value="Submit"><br><br>
    </form>
<?php

?>
</body>
</html>
