<?php
// edit_rep_form.php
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
    <title>Edit Recipe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h2 class="mb-4">Edit Recipe</h2>
    <form action="update_rep.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="recipe_id" value="<?php echo $recipe['recipe_id']; ?>">

        <div class="mb-3">
            <label for="recipe_name" class="form-label">Recipe Name</label>
            <input type="text" name="recipe_name" id="recipe_name" class="form-control" value="<?php echo htmlspecialchars($recipe['recipe_name']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <input type="text" name="type" id="type" class="form-control" value="<?php echo htmlspecialchars($recipe['type']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="difficulty" class="form-label">Difficulty</label>
            <input type="text" name="difficulty" id="difficulty" class="form-control" value="<?php echo htmlspecialchars($recipe['difficulty']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="duration" class="form-label">Duration</label>
            <input type="text" name="duration" id="duration" class="form-control" value="<?php echo htmlspecialchars($recipe['duration']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="country" class="form-label">Country</label>
            <input type="text" name="country" id="country" class="form-control" value="<?php echo htmlspecialchars($recipe['country']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="ingredient" class="form-label">Ingredients (separate with /)</label>
            <textarea name="ingredient" id="ingredient" class="form-control" rows="4" required><?php echo htmlspecialchars($recipe['ingredient']); ?></textarea>
        </div>

        <div class="mb-3">
            <label for="cooking_method" class="form-label">Cooking Method (separate with /)</label>
            <textarea name="cooking_method" id="cooking_method" class="form-control" rows="4" required><?php echo htmlspecialchars($recipe['cooking_method']); ?></textarea>
        </div>

        <div class="mb-3">
            <label for="recipe_img" class="form-label">Recipe Image (optional)</label>
            <input type="file" name="recipe_img" id="recipe_img" class="form-control">
            <input type="hidden" name="existing_img" value="<?php echo $recipe['recipe_img']; ?>">
        </div>

        <button type="submit" class="btn btn-success">Update Recipe</button>
        <a href="recipe_edit.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
