<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1 class="text-center mt-3">fetch image</h1>

        <div class="container">
            <div class="row">
                <div class="col-8 mx-auto">
                    
                <table class="table table-bordered table-hover table-striped">

                <tr>
                    <th>id</th>
                    <th>Image</th>
                </tr>

                <?php   
                include "connection.php";
                $fetch_image = mysqli_query($con, "SELECT * FROM image_uploading");
                   foreach($fetch_image as $data){
                    ?>
                    <tr>
                    <td><?php echo $data['id'];?></td>
                    <td><img src="./image/<?php echo $data['image'];?>" alt="" height="100"></td>
                    </tr>

                    <?php
                   } 

                ?>

                </table>
                </div>
            </div>
        </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>