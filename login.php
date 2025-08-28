<?php
session_start();
include("dbconnection.php");

if(!isset($_SESSION["login_counter"])){
    $_SESSION["login_counter"]=0;
}
$counter = $_SESSION["login_counter"];

if(isset($_POST["login"])){
    $uname = $_POST["uname"];
    $pass = $_POST["password"];
    $check = "SELECT * FROM users where username = '$uname'";
    $result = mysqli_query($conn, $check);
    $num_rows = mysqli_num_rows($result);
    if($num_rows > 0){
        $record = mysqli_fetch_array($result);
        $pws = $record["password"];
        $uid= $record["user_id"];
        $role = $record["role"];
        $uname = $record["username"];
        if(password_verify($pass, $pws)){
          setcookie("show_welcome", "yes", time() + 1800, "/");
            if($uname=="admin" || $role == "admin"){
              echo "<script>
                alert('You have logged in as Admin successfully');
                </script>";
                $_SESSION["u_id"]=$uid;
                $_SESSION["role"]="admin";
                echo "<script>
                    window.location.href='home.php';
                </script>";
            }
            else if($role == "chef"){
              echo "<script>
                alert('You have logged in as Chef successfully');
                </script>";
                $_SESSION["u_id"]=$uid;
                $_SESSION["role"]="chef";
                echo "<script>
                    window.location.href='home.php';
                </script>";
            }
            else{
                $_SESSION["u_id"]=$uid;
                $_SESSION["role"]="user";
                echo "<script>
                    window.location.href='home.php';
                </script>";
            }
        }else{
            $counter++;
            $_SESSION["login_counter"] = $counter;

            if($counter == 3){
                echo "<script>alert(' You have limited 3 attempts.Wait for 1 mins');
                window.location.href='login_timer.php';</script>";

                setcookie("login_counter","c",time()+1*60);
            }
            else if($counter == 2){
                echo "<script>alert('Wrong Password. Please Try Again, 1 attempt left');
                    window.location.href='login.php';</script>";
            }
            else{
                echo "<script>alert('Wrong Password. Please Try Again, 2 attempts left');
                window.location.href='login.php';</script>";
            }
        }
    }else{
        echo "<script>
        alert('There is no user with this username!');
        window.location.href='login.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <link rel="stylesheet" href="css/style.css?<?php echo time() ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="back_web">
      <a href="home.php"><i class="fa-solid fa-left-long"></i> Back To Home</a>
    </div>
  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
      <h3 class="text-center mb-4">Login</h3>
      <form action="" method="POST">
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="uname" name="uname" placeholder="Enter Your Username" required>
          <label for="uname">Username</label>
        </div>
        <div class="form-floating mb-3">
          <input type="password" class="form-control" id="password" name="password" placeholder="Enter Your Password" required>
          <label for="password">Password</label>
        </div>
        <div class="mb-3 text-end">
          <a href="#" class="text-decoration-none">Forgot Password?</a>
        </div>
        <div class="d-grid">
          <button type="submit" name="login" class="btn btn-primary">Login</button>
        </div>
      </form>
      <div class="text-center mt-3">
        <span>Don't have an account? <a href="register.php" class="text-decoration-none">Register</a></span>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS (optional) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
