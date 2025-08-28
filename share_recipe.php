<?php
include("dbconnection.php");
session_start();

if (!isset($_SESSION['u_id'])) {
    echo "<script>
        alert('You are currently using Guest Account! Please Login.');
        window.location.href = 'login.php';
    </script>";
    exit;
}

if($_SESSION['role']=="admin"){
    $reg_pf = "admin_panel.php";
    }
    // else if($_SESSION["role"]== "chef"){
    // $reg_pf = "chef_profile.php";
    // }
    else{
    $reg_pf = "profile.php";
    }

$u_id   = intval($_SESSION['u_id']);
$rep_id = intval($_GET['id'] ?? 0);
$date   = date('Y-m-d');



if ($rep_id > 0) {
    $insert = "INSERT INTO recipe_share (recipe_id, shared_by, share_date)
               VALUES ($rep_id, $u_id, '$date')";
    mysqli_query($conn, $insert);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shared</title>
</head>
<body>
<script>
// Custom dialog after sharing
if (confirm("✅ You Shared a Post!\n\nDo You Want to see Shared Post?")) {
    window.location.href = "<?php echo $reg_pf; ?>";
} else {
    window.location.href = "recipe.php";
}
</script>
</body>
</html>