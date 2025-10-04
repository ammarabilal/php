
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="post" enctype="multipart/form-data"> 
        <label>Uplod Image</label>
        <input type="file" name ="uploding" >
        <input type="submit" name="submit" value="Submit">
    </form>
<?php
include("connection.php");
error_reporting(0); // controlling warning on uploding image because it give value in array
if(isset ($_POST["submit"])){
    // echo ($_FILES['uploding']);  // it is for image and give value in array 
    // print_r($_FILES['uploding']);
    $img_name = $_FILES['uploding']['name'];
    $tmp_name = $_FILES['uploding']['tmp_name'];
    $img_type = $_FILES['uploding']['type'];
    $img_size = $_FILES['uploding']['size'];
    $img_path = 'images/';
    // echo ("".$img_name);
    if(strtolower($img_type)== "image/jpg" || strtolower($img_type)== "image/jpeg" || strtolower($img_type)== "image/png"){
        if($img_size <= 1000000){
        $img_path ="images/".$img_name;
        $query = "insert into imag_tabel (image_path) values('$img_path')";
        $run = mysqli_query($con,$query);
        if($run){
            echo ("
            <script>
            alert('file uploded') ;
            </script>");
        }
        else{
            echo ("
            <script>
            alert(' file not uploded') ;
            </script>");
        }
    }else{
        echo ("<script>
        alert('file should be of 1 MB');
        </script>");
    }
    }
    
    else{
        echo ("<script>
        alert('type not supported');
        </script>");
    }


}

?>
</body>
</html>