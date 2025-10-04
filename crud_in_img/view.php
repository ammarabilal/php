<?php
   include 'connection.php';

   $query = "select * from data_by_image";
   if(isset($_GET['submit'])){
 
    $query = "select * from  data_by_image where id = ".$_GET['search'];
   }
   $run = mysqli_query($con, $query);
   $count = mysqli_num_rows($run);

//    $data = mysqli_fetch_assoc($run);
//    print_r($data);

if ($count != 0) {
echo"
<form action='' method='get' align='center'>
    <label for='search'>Search</label>
    <input type='number' name='search' id='search'>
    <input type='submit' value='submit' name ='submit'>

</form> 

<br><br>
<table border=1 align='center'>
<tr>
<th>Id:</th>
<th>Name:</th>
<th>Gender:</th>
<th>Age:</th>
<th>Class:</th>
<th>Image:</th>
<th>Edit:</th>
<th>Delete:</th>
</tr>
";
    while($data = mysqli_fetch_assoc($run)) {

        echo "<tr>
<td>{$data['id']}</td>   
<td>{$data['name']}</td>
<td>{$data['gender']}</td>
<td>{$data['age']}</td>
<td>{$data['class']}</td>
<td><img src ='{$data["image"]}' height ='150px' width ='150px'></td>
<td><a href='update.php?&id=$data[id]&name=$data[name]&gender=$data[gender]&age=$data[age]&class=$data[class]'>Edit</a></td>
<td><a href='delete.php?name=$data[name]'>Delete</a></td>
</tr>";

    // echo " ".$data["Name"]." ".$data["FName"]." ".$data["Contact"]." ".$data["Batch"];
    }
    echo "</table>";
    
}
 ?>
