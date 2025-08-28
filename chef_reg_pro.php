<?php
    include("dbconnection.php");

    if(isset($_POST["register"])){
        $fname = $_POST["fname"];
        $lname = $_POST["lname"];
        $uname = $_POST["uname"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $con_pws = $_POST["con_pws"];
        $phone = $_POST["phone"];
        $profile_name = $_FILES["profile"]["name"];
        $tmp_name = $_FILES["profile"]["tmp_name"];
        $target = "upload/".$profile_name;

        $check = "SELECT * FROM users where email = '$email'";
        $result = mysqli_query($conn, $check);
        $num_rows = mysqli_num_rows($result);
        if($num_rows > 0){
            echo "<script>
            alert('User Account is registered with this email');
            window.location.href='register.php';</script>";
        }else{
            if($con_pws == $password){
                copy($tmp_name, $target);
                $hased = password_hash($password,PASSWORD_DEFAULT);
                $insert = "INSERT INTO users(firstname,lastname,username,email,phone,role,profile,password) VALUES('$fname','$lname','$uname','$email','$phone','chef','$target','$hased')";
                $result2 = mysqli_query($conn, $insert);
                if($result2){
                    echo "<script>
                    alert('Successfully Registered!');
                    window.location.href='login.php';</script>";
                }
                else{
                    echo "<script>
                    alert('Something Went Wrong!');
                    window.location.href='register.php';</script>";
                }
            }else{
                echo "<script>
                alert('Password doesn't match!');
                window.location.href='register.php';</script>";
            }
        }
    }
?>