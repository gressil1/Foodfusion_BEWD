<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register</title>
  <link rel="stylesheet" href="css/style.css?<?php echo time() ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <?php
  if ($_SESSION["role"] != "admin") {
    echo "<script>
        alert('This is only for admin! Please login first.');
        window.location.href='login.php';
    </script>";
} else {

?>
    <div class="back_web">
      <a href="userlist.php"><i class="fa-solid fa-left-long"></i> Back To Website</a>
    </div>
  <section class="container py-5">
    <h2 class="mb-4 text-center">Register Now</h2>
    <form action="chef_reg_pro.php" method="POST" enctype="multipart/form-data" class="row g-3">

      <div class="col-md-6 form-floating">
        <input type="text" class="form-control" id="fname" name="fname" placeholder="First Name" required>
        <label for="fname">First Name</label>
      </div>

      <div class="col-md-6 form-floating">
        <input type="text" class="form-control" id="lname" name="lname" placeholder="Last Name" required>
        <label for="lname">Last Name</label>
      </div>

      <div class="col-md-6 form-floating">
        <input type="text" class="form-control" id="uname" name="uname" placeholder="User Name" required>
        <label for="uname">User Name</label>
      </div>

      <div class="col-md-6 form-floating">
        <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
        <label for="email">Email</label>
      </div>

      <div class="col-md-6 form-floating">
        <input type="text" class="form-control" id="phone" name="phone" placeholder="Phone Number" required>
        <label for="phone">Phone Number</label>
      </div>

      <div class="col-md-6">
        <label for="profile" class="form-label">Profile Picture</label>
        <input type="file" class="form-control" id="profile" name="profile">
      </div>

      <div class="col-md-6 form-floating">
        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
        <label for="password">Password</label>
      </div>

      <div class="col-md-6 form-floating">
        <input type="password" class="form-control" id="conpassword" name="con_pws" placeholder="Confirm Password" required>
        <label for="conpassword">Confirm Password</label>
      </div>

      <div class="col-12 d-flex justify-content-between">
        <input type="submit" name="register" value="Register" class="btn btn-primary px-4">
        <input type="reset" name="reset" value="Clear" class="btn btn-secondary px-4">
      </div>

    </form>
  </section>
  <?php } ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/javascript.js"></script>
</body>
</html>
