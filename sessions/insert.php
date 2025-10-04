<?php
include "connection.php";
if(isset($_POST["btn"])) {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $course = $_POST["course"];
    $query ="insert into student(id,name,email,course)values('$id','$name','$email','$course')";
    $run = mysqli_query($conn, $query);
    if ($run) {
       echo "<script>
       alert('inserted')
       window.location.href ='view.php';
       </script>";
    }
    else {
        echo "error";
}
}
?>