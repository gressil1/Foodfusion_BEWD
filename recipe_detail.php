<?php
include("dbconnection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Recipe Detail</title>
  <link rel="stylesheet" href="css/style.css?<?php echo time(); ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include('header.php'); ?>

<?php
$rep_id = $_GET["id"] ?? 0;
$rep_id = intval($rep_id);

$sql = "SELECT r.*, u.firstname, u.lastname
        FROM recipe r 
        JOIN users u ON r.user_id = u.user_id
        WHERE r.recipe_id = $rep_id";
$result = mysqli_query($conn, $sql);

if ($record = mysqli_fetch_assoc($result)) {
    $name       = $record["recipe_name"];
    $image      = $record["recipe_img"];
    $duration   = $record["duration"];
    $type       = $record["type"];
    $post_date  = $record["post_date"];
    $country    = $record["country"];
    $ingredient = $record["ingredient"];
    $method     = $record["cooking_method"];
    $uname      = $record["firstname"] . " " . $record["lastname"];

    $ingredient_list = array_filter(array_map('trim', explode('/', $ingredient)));
    $method_steps    = array_filter(array_map('trim', explode('/', $method)));
?>
<div class="container my-5">
  <div class="card shadow-lg p-4">
    <h2 class="text-center mb-4"><?php echo htmlspecialchars($name); ?></h2>
    <div class="sharing_btn">
      <a class="shar_btn" href="share_recipe.php?id=<?php echo $rep_id;?>"><i class="fa-regular fa-heart"></i> Add to Favourite</a>
    </div>
    <div class="row">
      <div class="col-md-6 text-center">
        <img src="<?php echo htmlspecialchars($image); ?>" alt="Recipe Image" class="img-fluid rounded" style="max-height: 350px; object-fit: cover;">
      </div>

      <div class="col-md-6">
        <p><strong>Type:</strong> <?php echo htmlspecialchars($type); ?></p>
        <p><strong>Duration:</strong> <?php echo htmlspecialchars($duration); ?></p>
        <p><strong>Country:</strong> <?php echo htmlspecialchars($country); ?></p>
        <p><strong>Posted Date:</strong> <?php echo htmlspecialchars($post_date); ?></p>
        <p><strong>Posted by:</strong> <?php echo htmlspecialchars($uname); ?></p>
      </div>
    </div>

    <hr class="my-4">

    <div class="mb-4">
      <h4>Ingredients</h4>
      <ul class="list-group">
        <?php foreach ($ingredient_list as $item): ?>
          <li class="list-group-item"><?php echo htmlspecialchars($item); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="mb-4">
  <h4>Cooking Method</h4>
  <ol class="list-group list-group-numbered">
    <?php foreach ($method_steps as $step): ?>
      <li class="list-group-item"><?php echo htmlspecialchars($step); ?></li>
    <?php endforeach; ?>
  </ol>
</div>
  </div>
</div>
<?php
} else {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Recipe not found.</div></div>";
}
?>

<?php include('footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/javascript.js"></script>
</body>
</html>
