
    <?php
    include("connection.php");
  
    if(isset($_POST['submit'])){
        $name = $_POST['name'];
        $gender =$_POST['gender'];
        $age =$_POST['age'];
        $class =$_POST['class'];
        $image_name = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $img_type = $_FILES['image']['type'];
        $img_size = $_FILES['image']['size'];
        $folder = 'images/';
        $query = "insert into data_by_image(name , gender , age , class , image ) values ('$name' ,'$gender', '$age' ,'$class' ,'$folder' )";
        $run = mysqli_query($con , $query);
        if($run){
            echo ("<script> alert('inserted');
            window.location.href = 'home.php' ; 
            </script>");
        }else{
            echo ("error!");
        }
    }
    ?>
