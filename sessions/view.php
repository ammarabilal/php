<?php
include('connection.php');
echo'<br>';
$query="select * from student";
$run=mysqli_query($conn,$query);
$count= mysqli_num_rows($run);
echo $count;
$data=mysqli_fetch_assoc($run);
print_r($data);

if($count !=0){
    echo"<table border=1 align=center>
    <tr>
    <th>id</th>
    <th>name</th>
    <th>email</th>
    <th>course</th>
    </tr>
    ";
    while ($data=mysqli_fetch_assoc($run)) {
    //    echo "".$data["name"]."".$data["designation"].$data["salary"].$data["city"]."<br>";
    echo"<tr>
     <td>{$data["id"]}</td>
    <td>{$data["name"]}</td>
    <td>{$data["email"]}</td>
    <td>{$data["course"]}</td>
    </tr>" ;
}
    echo"</table>";
   
}

?>