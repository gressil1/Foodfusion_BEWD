<?php 
session_start();
include("dbconnection.php");

// Initialize variables for search and filter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$role_filter = isset($_GET['role_filter']) ? $_GET['role_filter'] : '';

// Build the base query with optional search and filter
$user_qy = "SELECT * FROM users WHERE 1";

// Add search condition if search is not empty
if ($search !== '') {
    $search_escaped = mysqli_real_escape_string($conn, $search);
    $user_qy .= " AND (
        firstname LIKE '%$search_escaped%' OR
        lastname LIKE '%$search_escaped%' OR
        username LIKE '%$search_escaped%' OR
        email LIKE '%$search_escaped%'
    )";
}

// Add role filter if selected and not empty or "all"
if ($role_filter !== '' && $role_filter !== 'all') {
    $role_escaped = mysqli_real_escape_string($conn, $role_filter);
    $user_qy .= " AND role = '$role_escaped'";
}

$result1 = mysqli_query($conn, $user_qy);
$num_rows1 = mysqli_num_rows($result1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>User List</title>
    <link rel="stylesheet" href="css/style.css?<?php echo time(); ?>" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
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
    $fname = $admin["firstname"];
    $lname = $admin["lastname"];
    $name = $admin["firstname"] . " " . $admin["lastname"];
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
    <div class="user_list">
        <div class="back_web">
      <a href="home.php"><i class="fa-solid fa-left-long"></i> Back To Website</a>
    </div>
      <h2><i class="fas fa-users"></i> User List</h2>

      <form method="GET" class="search-filter-container">
        <input
          type="text"
          name="search"
          placeholder="Search by first name, last name, username or email"
          value="<?php echo htmlspecialchars($search); ?>"
          class="form-control userlist_search"
          aria-label="Search Users"
        />

        <select name="role_filter" class="form-select userlist_select" aria-label="Filter by role">
          <option value="all" <?php if ($role_filter === 'all' || $role_filter === '') echo 'selected'; ?>>All Roles</option>
          <option value="admin" <?php if ($role_filter === 'admin') echo 'selected'; ?>>Admin</option>
          <option value="chef" <?php if ($role_filter === 'chef') echo 'selected'; ?>>Chef</option>
          <option value="user" <?php if ($role_filter === 'user') echo 'selected'; ?>>User</option>
          <!-- Add more roles here if applicable -->
        </select>

        <button type="submit" class="btn btn-primary">Search</button>

        <a href="chef_reg.php" class="btn btn-success btn-register-chef ms-2">Register Chef</a>
      </form>

      <table class="table table-hover align-middle table-bordered">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Profile</th>
            <th>Full Name</th>
            <th>Username</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          if ($num_rows1 > 0) {
            while ($users = mysqli_fetch_assoc($result1)) {
                $uid = $users["user_id"];
                $fullname = $users["firstname"] . " " . $users["lastname"];
                $uname = $users["username"];
                $email = $users["email"];
                $phone = $users["phone"];
                $profile = $users["profile"];
                $role = $users["role"];
          ?>
          <tr>
            <td><?php echo htmlspecialchars($uid); ?></td>
            <td><img src="<?php echo htmlspecialchars($profile); ?>" alt="Profile"></td>
            <td><?php echo htmlspecialchars($fullname); ?></td>
            <td><?php echo htmlspecialchars($uname); ?></td>
            <td><?php echo htmlspecialchars($email); ?></td>
            <td><?php echo htmlspecialchars($phone); ?></td>
            <td><?php echo htmlspecialchars(ucfirst($role)); ?></td>
            <td><a href="user_detail.php?id=<?php echo urlencode($uid); ?>" class="btn btn-info btn-sm">Check Detail</a></td>
          </tr>
          <?php
            }
          } else {
          ?>
          <tr>
            <td colspan="8" class="text-center">No users found.</td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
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
