<?php 
    session_start();
    include ("dbconnection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
      <link rel="stylesheet" href="css/style.css?<?php echo time(); ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
    <?php
if ($_SESSION["role"] != "admin") {
    echo "<script>
        alert('This is only for admin! Please login first.');
        window.location.href='login.php';
    </script>";
} else {
    $uid = $_SESSION["u_id"];
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = mysqli_fetch_assoc($result);
    $uname = $admin["firstname"] . " " . $admin["lastname"];
    $profile = $admin["profile"];
?>
<div class="menu-icon d-md-none" onclick="toggleNavbar()"><i class="fa-solid fa-bars"></i> Menu</div>
<div class="admin_nav">
  <div class="admin_navbar" id="adminNavbar">
    <div class="close-icon d-md-none" onclick="toggleNavbar()"><i class="fa-solid fa-xmark"></i> Close</div>
    <!-- Admin Profile -->
    <div class="admin-profile">
      <img src="<?php echo htmlspecialchars($profile); ?>" alt="Admin Photo" />
      <h6><?php echo htmlspecialchars($uname); ?></h6>
    </div>

    <!-- Menu Links -->
    <a href="admin_panel.php">Dashboard</a>
    <a href="userlist.php">Users</a>
    <a href="recipe_edit.php">Recipe</a>
    <a href="resources_form.php">Resources</a>
    <a href="message_show.php">Messages</a>
    <a href="logout.php">Logout</a>
  </div>

  <!-- Admin Content -->
  <div class="content ur_div">
    <?php
                $conid = $_GET['id'];
                $cusqy = "SELECT * FROM users";
                $retc = mysqli_query($conn, $cusqy);
                $rec_cus = mysqli_fetch_assoc($retc);
                $cusemail = $rec_cus["email"];
                $profile = $rec_cus["profile"];
                $check = "SELECT * FROM contacts where id = '$conid'";
                $retcon = mysqli_query($conn, $check);
                $contact = mysqli_fetch_assoc($retcon);
                $email = $contact["email"];
                $name = $contact["fullname"];
                $msg = $contact["messages"];

                if($email == $cusemail){
                    $profile_show = $profile;
                }else{
                    $profile_show = "img/default.png";
                }
            ?>
            <div class="msg_detail">
                <img src="<?php echo $profile_show; ?>" alt="Customer Profile">
                <div class="msgtxt">
                    <h3><?php echo $name; ?></h3>
                    <p><strong>Email: </strong><?php echo $email; ?></p>
                    <p><strong>Message: </strong><?php echo $msg; ?></p>
                </div>
            </div>
    </div>
  </div>
</div>
<script>
  function toggleNavbar() {
    const navbar = document.getElementById("adminNavbar");
    navbar.classList.toggle("show");
  }
</script>
<?php } ?>
</body>
</html>