    <?php
  if(session_status()==PHP_SESSION_NONE){
    session_start();
  }
  
  $isLoggedIn = isset($_SESSION["u_id"]);
  $show_welcome = isset($_COOKIE['show_welcome']) && $_COOKIE['show_welcome'] === 'yes';

    if ($show_welcome) {
        // Remove the cookie so it only shows once
        setcookie("show_welcome", "", time() - 3600, "/");
    }
       
  if($isLoggedIn){

      $u_id = $_SESSION['u_id'];
      $user_qy = "SELECT * FROM users WHERE user_id = $u_id";
      $user_result = mysqli_query($conn, $user_qy);
      
      $users = mysqli_fetch_assoc($user_result);
      $profile = $users['profile'];
      $name = $users['firstname'];
      $lname = $users["lastname"];
      $email = $users["email"];
      $uname = $users["username"];
      $phone = $users["phone"];
      $fullname = $name.' '.$lname;
      $uid = $users["user_id"];

      $userProfilePic=$profile;
      $login_out = "logout.php";
      $login_outtext = "Sign out";
      $pf_text = "Profile";
      $user_name =$name;
      if($_SESSION['role']=="admin"){
        $reg_pf = "admin_panel.php";
      }
    //   else if($_SESSION["role"]== "chef"){
    //     $reg_pf = "chef_profile.php";
    //   }
      else{
        $reg_pf = "profile.php";
      }
  }
  else{
      $userProfilePic = "img/default.png";
      $login_out = "login.php";
      $login_outtext = "Sign in";
      $pf_text = "Register";
      $reg_pf = "register.php";
      $user_name = "Guest";
  }

?>
    <header>
        <nav class="navbar">
            <div class="nav_div">
                <div class="logo">
                    <a href="home.php"><img src="img/LOGO.png" alt="Logo"></a>
                </div>

            <ul class="navbar_nav">
                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="home.php">Home</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="recipe.php">Recipe Collection</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="cookbooks.php">Cookbook</a>
                </li>
                <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#">
                    Resources
                </a>
                <ul class="drop-menu">
                    <li><a class="dropdown-item" href="culinary.php">Culinary Resources</a></li>
                    <li><a class="dropdown-item" href="educational.php">Educational Resources</a></li>
                    <li><a class="dropdown-item" href="aboutus.php">About Us</a></li>
                </ul>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="contactus.php">Contact Us</a>
                </li>
            </ul>
            </div>
            <ul class="profile">
                <div class="humburger">
                    <i class="fa-solid fa-bars"></i>
                </div>
                <li><a href="#"><img src="<?php echo $userProfilePic; ?>" alt="User's Profile" onerror="this.onerror=null; this.src='img/default.png';"></a>
                    <ul class="profile_list">
                        <li><p><?php echo $user_name; ?></p></li>
                        <li><a href="<?php echo $reg_pf; ?>"><?php echo $pf_text; ?></a></li>
                        <li><a href="<?php echo $login_out; ?>"><?php echo $login_outtext; ?></a></li>
                    </ul>
                </li>
            </ul>
        </nav>
    </header>