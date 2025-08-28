<div class="profile_div">
    <div class="profile-card">
    <div class="profile-image">
      <img src="<?php echo htmlspecialchars($profile); ?>" alt="User Image">
    </div>
    <div class="profile-info">
      <h2><?php echo htmlspecialchars($fullname); ?></h2>
      <p><strong>Username:</strong> <?php echo htmlspecialchars($uname); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
      <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
    </div>
    <?php if(isset($_SESSION["role"])){
      if($_SESSION["role"]=="chef" || $_SESSION["role"]=="user"){
        ?>
    <div class="profile-actions">
      <?php echo "<a href='edit_profile.php?user_id=$uid' class='btn edit-btn'>Edit</a>"; ?>
      <a href="logout.php" class="btn logout-btn">Logout</a>
    </div>
    <?php }
    } ?>
  </div>
</div>