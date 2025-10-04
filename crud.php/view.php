<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <?php
   include 'connection.php';

   $query = "select * from employee";
   if(isset($_GET['submit'])){
 
    $query = "select * from employee where name = ".$_GET['search'];
   }
   $run = mysqli_query($con, $query);
   $count = mysqli_num_rows($run);

//    $data = mysqli_fetch_assoc($run);
//    print_r($data);

if ($count != 0) {
echo"
<form action='' method='get' align='center'>
    <label for='search'>Search</label>
    <input type='text' name='search' id='search'>
    <input type='submit' value='submit' name ='submit'>

</form> 

<br><br>
<table border=1 align='center'>
<tr>
<th>Name:</th>
<th>Salary:</th>
<th>Edit:</th>
<th>Delete:</th>
</tr>
";
    while($data = mysqli_fetch_assoc($run)) {

        echo "<tr>
   
<td>{$data['name']}</td>
<td>{$data['salary']}</td>
<td><a href='update.php?name=$data[name]&salary=$data[salary]'>Edit</a></td>
<td><a href='delete.php?name=$data[name]'>Delete</a></td>
</tr>";

    // echo " ".$data["Name"]." ".$data["FName"]." ".$data["Contact"]." ".$data["Batch"];
    }
    echo "</table>";
    
}
 ?>


</body>
</html>
