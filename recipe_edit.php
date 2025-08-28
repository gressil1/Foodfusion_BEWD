<?php
session_start();
include("dbconnection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Recipe Management</title>
  <link rel="stylesheet" href="css/style.css?<?php echo time(); ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<?php
if ($_SESSION["role"] != "admin") {
    echo "<script>
        alert('This is only for admin! Please log in first.');
        window.location.href='login.php';
    </script>";
    exit;
} else {
    $uid = $_SESSION["u_id"];
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = mysqli_fetch_assoc($result);
    $name = $admin["firstname"] . " " . $admin["lastname"];
    $profile = $admin["profile"];
?>

<div class="menu-icon d-md-none" onclick="toggleNavbar()"><i class="fa-solid fa-bars"></i> Menu</div>
<div class="admin_nav">
  <div class="admin_navbar" id="adminNavbar">
    <div class="close-icon d-md-none" onclick="toggleNavbar()"><i class="fa-solid fa-xmark"></i> Close</div>
    <div class="admin-profile">
      <img src="<?php echo htmlspecialchars($profile); ?>" alt="Admin Photo"/>
      <h6><?php echo htmlspecialchars($name); ?></h6>
    </div>
    <a href="admin_panel.php">Dashboard</a>
    <a href="userlist.php">Users</a>
    <a href="recipe_edit.php">Recipe</a>
    <a href="resources_form.php">Resources</a>
    <a href="message_show.php">Messages</a>
    <a href="logout.php">Logout</a>
  </div>

  <div class="content">
    <div class="back_web">
      <a href="home.php"><i class="fa-solid fa-left-long"></i> Back To Website</a>
    </div>
    <div class="admin-recipe-container">
    <h2 class="mb-3">Manage Your Recipes</h2>

    <div class="admin-recipe-header">
      <input type="text" id="searchInput" placeholder="Search by name or type..." class="form-control" />
      <select id="filterType" class="form-select">
        <option value="">All Types</option>
        <option value="breakfast">Breakfast</option>
        <option value="lunch">Lunch</option>
        <option value="dinner">Dinner</option>
        <option value="dessert">Dessert</option>
      </select>
    </div>

    <div class="admin-recipe-table">
      <table id="recipeTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Type</th>
            <th>Difficulty</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $recipe_qy = "SELECT * FROM recipe WHERE user_id = $uid";
        $result2 = mysqli_query($conn, $recipe_qy);
        while ($row = mysqli_fetch_assoc($result2)) {
            echo "<tr class='recipe-row'>";
            echo "<td>" . $row['recipe_id'] . "</td>";
            echo "<td><img src='" . htmlspecialchars($row['recipe_img']) . "' alt='recipe'></td>";
            echo "<td class='recipe-name'>" . htmlspecialchars($row['recipe_name']) . "</td>";
            echo "<td class='recipe-type'>" . htmlspecialchars($row['type']) . "</td>";
            echo "<td>" . htmlspecialchars($row['difficulty']) . "</td>";
            echo "<td>
            <a href='detail_rep.php?id=".$row["recipe_id"]."' class='btn btn-sm'>View Detail</a>
            <a href='edit_rep_form.php?id=" . $row['recipe_id'] . "' class='btn btn-sm btn-primary'>Edit</a>
            <a href='delete_rep.php?id=".$row["recipe_id"]."' class='btn btn-sm btn-danger'>Delete</a></td>";
            echo "</tr>";
        }
        ?>
        </tbody>
      </table>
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

  const searchInput = document.getElementById('searchInput');
  const filterType = document.getElementById('filterType');
  const rows = document.querySelectorAll('.recipe-row');

  function filterTable() {
    const search = searchInput.value.toLowerCase();
    const type = filterType.value.toLowerCase();

    rows.forEach(row => {
      const name = row.querySelector('.recipe-name').textContent.toLowerCase();
      const recipeType = row.querySelector('.recipe-type').textContent.toLowerCase();
      const matchSearch = name.includes(search);
      const matchType = type === '' || recipeType === type;
      row.style.display = matchSearch && matchType ? '' : 'none';
    });
  }

  searchInput.addEventListener('input', filterTable);
  filterType.addEventListener('change', filterTable);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
