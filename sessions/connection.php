<?php
 $conn = mysqli_connect("localhost","root","","employeee");
 if ($conn) {
   echo "connection established";
 }
 else {
    echo "connection not established";
 }
?>