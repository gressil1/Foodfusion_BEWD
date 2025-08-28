<?php
include("dbconnection.php");

if(isset($_POST["submit"])){
    $firstname = $_POST["firstname"];
    $lastname = $_POST["lastname"];
    $uname = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $check = "SELECT * FROM users WHERE username = '$uname'";
    $result = mysqli_query($conn,$check);
    $num_rows = mysqli_num_rows($result);

    if($num_rows==1){
        echo "<script>
        alert('This username already exist!');
        window.location.href='home.php';</script>";
    }
    else{
         $hashed_pws=password_hash($password,PASSWORD_DEFAULT);
         $insert = "INSERT INTO users(firstname,lastname,username,email,phone,role,profile,password) VALUES ('$firstname','$lastname','$uname','$email','','user','','$hashed_pws')";
         
         if(mysqli_query($conn,$insert)){

            echo "<script>
            alert('You Joined To Our Community! Login Now');
            window.location.href='login.php';</script>";
         }else{
            echo "<script>
            alert('Something Went Wrong!');
            window.location.href='home.php';</script>";
         }

    }
}



?>