<?php
// detail_rep.php
session_start();
include("dbconnection.php");

if (!isset($_GET['id'])) {
    echo "<script>alert('No recipe ID provided.'); window.location.href='recipe_edit.php';</script>";
    exit;
}

$recipe_id = $_GET['id'];
$query = "SELECT * FROM recipe WHERE recipe_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $recipe_id);
$stmt->execute();
$result = $stmt->get_result();
$recipe = $result->fetch_assoc();

if (!$recipe) {
    echo "<script>alert('Recipe not found.'); window.location.href='recipe_edit.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h2 class="mb-4">Recipe Detail</h2>
    <div class="card mb-3">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="<?php echo htmlspecialchars($recipe['recipe_img']); ?>" class="img-fluid rounded-start" alt="Recipe Image">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($recipe['recipe_name']); ?></h5>
                    <p class="card-text"><strong>Type:</strong> <?php echo $recipe['type']; ?></p>
                    <p class="card-text"><strong>Difficulty:</strong> <?php echo $recipe['difficulty']; ?></p>
                    <p class="card-text"><strong>Duration:</strong> <?php echo $recipe['duration']; ?></p>
                    <p class="card-text"><strong>Country:</strong> <?php echo $recipe['country']; ?></p>
                    <p class="card-text"><strong>Post Date:</strong> <?php echo $recipe['post_date']; ?></p>
                    <p class="card-text"><strong>Ingredients:</strong><br><?php echo nl2br(htmlspecialchars(str_replace('/', "\n", $recipe['ingredient']))); ?></p>
                    <p class="card-text"><strong>Cooking Method:</strong><br><?php echo nl2br(htmlspecialchars(str_replace('/', "\n", $recipe['cooking_method']))); ?></p>
                </div>
            </div>
        </div>
    </div>
    <a href="recipe_edit.php" class="btn btn-secondary">Back to Recipes</a>
    <?php echo "<a href='edit_rep_form.php?id=$recipe_id' class='btn btn-sm btn-primary'>Edit</a>"; ?>
</div>
</body>
</html>