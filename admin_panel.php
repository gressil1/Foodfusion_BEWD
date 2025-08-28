<?php
    session_start();
    include("dbconnection.php");

    $user_query = "SELECT * FROM users";
    $result1 = mysqli_query($conn, $user_query);
    $num_user = mysqli_num_rows($result1);

    $recipe_qy = "SELECT * FROM recipe";
    $result2 = mysqli_query($conn, $recipe_qy);
    $num_recipe = mysqli_num_rows($result2);

    $msg_qy = "SELECT * FROM contacts";
    $result3 = mysqli_query($conn, $msg_qy);
    $num_msg = mysqli_num_rows($result3);

    $cookqy = "SELECT * FROM cookbooks";
    $result4 = mysqli_query($conn,$cookqy);
    $num_book = mysqli_num_rows($result4);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Vertical Navbar</title>
  <link rel="stylesheet" href="css/style.css?<?php echo time(); ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
<?php
if($_SESSION["role"]!="admin"){
    echo "<script>
        alert('This is only for admin!Please Go login First.');
        window.location.href='login.php';
    </script>";
}else{
    $uid = $_SESSION["u_id"];
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = mysqli_fetch_assoc($result);
    $fname = $admin["firstname"];
    $lname = $admin["lastname"];
    $name = $admin["firstname"]." ".$admin["lastname"];
    $uname = $admin["username"];
    $email = $admin["email"];
    $profile = $admin["profile"];
?>
<div class="menu-icon d-md-none" onclick="toggleNavbar()"><i class="fa-solid fa-bars"></i> Menu</div>
<div class="admin_nav">
  <div class="admin_navbar" id="adminNavbar">
    <div class="close-icon d-md-none" onclick="toggleNavbar()"><i class="fa-solid fa-xmark"></i> Close</div>
    <!-- Admin Profile -->
    <div class="admin-profile">
      <img src="<?php echo htmlspecialchars($profile); ?>" alt="Admin Photo"/>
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

  <!-- Main Content -->
  <div class="content">
    <div class="back_web">
      <a href="home.php"><i class="fa-solid fa-left-long"></i> Back To Website</a>
    </div>
    <div class="list_dt">
    <div class="dt_num" tabindex="0">
      <i class="fa-solid fa-user"></i>
      <span class="detail_info">
        <h6>No of Users</h6>
        <p><?php echo htmlspecialchars($num_user); ?></p>
      </span>
    </div>
    <div class="dt_num" tabindex="0">
      <i class="fa-solid fa-bowl-food"></i>
      <span class="detail_info">
        <h6>No of Recipes</h6>
        <p><?php echo htmlspecialchars($num_recipe); ?></p>
      </span>
    </div>
    <div class="dt_num" tabindex="0">
      <i class="fa-solid fa-utensils"></i>
      <span class="detail_info">
        <h6>No of Cookbook</h6>
        <p><?php echo htmlspecialchars($num_book); ?></p>
      </span>
    </div>
    <div class="dt_num" tabindex="0">
      <i class="fa-solid fa-message"></i>
      <span class="detail_info">
        <h6>No of Messages</h6>
        <p><?php echo htmlspecialchars($num_msg); ?></p>
      </span>
    </div>
    </div>

    <!-- admin Profile -->
    <div class="container mt-4" id="admin_pf">
  <div class="card shadow-sm p-4">
    <div class="d-flex align-items-center mb-3">
      <img class="admin_profile" src="<?php echo htmlspecialchars($profile); ?>" alt="Admin Photo" class="rounded-circle me-3" width="80" height="80">
      <div class="info_card">
        <h5 class="mb-0"><?php echo htmlspecialchars($uname); ?></h5>
        <small class="text-muted"><?php echo htmlspecialchars($email); ?></small>
      </div>
      <button class="btn btn-primary ms-auto" onclick="toggleEdit()">Edit</button>
    </div>

    <!-- Display Info -->
    <div id="adminInfo">
      <p><strong>Name:</strong> <?php echo htmlspecialchars($name ?? 'N/A'); ?></p>
      <p><strong>Username:</strong> <?php echo htmlspecialchars($uname); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
      <p><strong>Phone:</strong> <?php echo htmlspecialchars($admin["phone"] ?? 'N/A'); ?></p>
    </div>

    <!-- Editable Form (hidden by default) -->
    <form id="editForm" action="update_admin.php" method="POST" enctype="multipart/form-data" class="d-none">
      <input type="hidden" name="user_id" value="<?php echo $uid; ?>">

      <div class="mb-3">
        <label class="form-label">Profile Photo</label><br>
        <input type="file" name="profile" accept="image/*" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">First Name</label>
        <input type="text" name="fname" class="form-control" value="<?php echo htmlspecialchars($fname ?? ''); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Last Name</label>
        <input type="text" name="lname" class="form-control" value="<?php echo htmlspecialchars($lname ?? ''); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($uname); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($admin["phone"] ?? ''); ?>">
      </div>

      <button type="submit" name="update" class="btn btn-success">Update</button>
      <button type="button" class="btn btn-secondary ms-2" onclick="toggleEdit()">Cancel</button>
    </form>
  </div>
</div>

  </div>
</div>

<?php } ?>
<script>
  function toggleNavbar() {
    const navbar = document.getElementById('adminNavbar');
    navbar.classList.toggle('show');
  }

  document.querySelectorAll('.dt_num').forEach(dt => {
  // Show on hover
  dt.addEventListener('mouseenter', () => {
    dt.classList.add('show-detail');
  });
  dt.addEventListener('mouseleave', () => {
    dt.classList.remove('show-detail');
  });
  
  // Also toggle on click (for mobile friendliness)
  dt.addEventListener('click', () => {
    dt.classList.toggle('show-detail');
  });
  
  // Optional: hide detail on clicking elsewhere
  document.body.addEventListener('click', (e) => {
    if (!dt.contains(e.target)) {
      dt.classList.remove('show-detail');
    }
  });
});

function toggleEdit() {
    const info = document.getElementById('adminInfo');
    const form = document.getElementById('editForm');
    info.classList.toggle('d-none');
    form.classList.toggle('d-none');
  }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
