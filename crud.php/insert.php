<?php
include("connection.php");
if(isset($_POST["submit"])){
$name =$_POST["name"];
$fname =$_POST["fname"];
$salary =$_POST["salary"];
$query = "insert into employee(name , `father name` ,salary ) values ('$name' ,'$fname', '$salary' )";
$run =mysqli_query( $con , $query);
if($run){
    echo ("<script> alert('inserted');
    window.location.href = 'view.php' ; 
    </script>");
}else{
    echo ("error!");
}
}
?>