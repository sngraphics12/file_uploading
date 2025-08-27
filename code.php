<?php 
include "connection.php";

if(isset($_POST['image-upload'])){

    $image_name = $_FILES['image']['name'];
    $image_size = $_FILES['image']['size'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $image_type = pathinfo($image_name, PATHINFO_EXTENSION);
    $destination = "image/".$image_name;

    //    echo "<pre>";
//     print_r($_FILES['image']);
//     echo "</pre>";

    if($image_size <= 5000000){

        if($image_type == 'jpg'  || $image_type == 'png'  || $image_type == 'jpeg' ||  $image_type == 'JPG'){

            if(move_uploaded_file($tmp_name, $destination)){

                $query = mysqli_query($con, "INSERT INTO image_uploading(image)VALUES('$image_name')");

                if($query){
                     echo "<script>
        alert('image uploaded successfully')
        location.assign('image_uploading.php')
        </script>";
                }

            }else{
                    echo "<script>
        alert('image not uploaded')
        location.assign('image_uploading.php')
        </script>";
            }

        }else{
              echo "<script>
        alert('file format not supported')
        location.assign('image_uploading.php')
        </script>";
        }

    }else{
        echo "<script>
        alert('file size should be less than or equal to 5MB')
        location.assign('image_uploading.php')
        </script>";
    }

    // echo move_uploaded_file($tmp_name, $destination);


}


?>