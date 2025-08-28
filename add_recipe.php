<?php
    include("dbconnection.php");

    if(isset($_POST["post"])){
        $name = $_POST["recipe_name"];
        $type = $_POST["type"];
        $duration = $_POST["duration"];
        $country = $_POST["country"];
        $image_name = $_FILES["recipe_img"]["name"];
        $temp_name = $_FILES["recipe_img"]["tmp_name"];
        $image_path = "upload/recipe/".$image_name;
        $date = $_POST["post_date"];
        $ingre = mysqli_escape_string($conn, $_POST["ingredient"]);
        $method = mysqli_escape_string($conn, $_POST["method"]);
        $postid = $_POST["postid"];
        if (!is_numeric($postid)) {
        echo "<script>alert('Invalid User ID'); window.location.href='recipe.php';</script>";
        exit;
    }
        $check = "SELECT * FROM recipe WHERE recipe_name = '$name' AND user_id = $postid AND post_date = '$date'";
        $result1 = mysqli_query($conn, $check);
        $num_rows = mysqli_num_rows($result1);
        if($num_rows > 0){
            echo "<script>
            alert('Already Posted!');
            window.location.href='recipe.php';</script>";
        }else{
            move_uploaded_file($temp_name, $image_path);
            $insert = "INSERT INTO recipe
            (recipe_name,recipe_img,type,duration,post_date,country,ingredient,cooking_method,user_id) VALUES
            ('$name','$image_path','$type','$duration','$date','$country','$ingre','$method','$postid')";

            if(mysqli_query($conn, $insert)){
                echo "<script>alert('A Recipe is successfully Posted!');
                window.location.href='recipe.php';</script>";
            }else{
                echo "<script>
            alert('Error in Posting!');
            window.location.href='recipe.php';</script>";
            }
        }
    }

?>