<?php
session_start();
include("dbconnection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recipe_id = $_POST['recipe_id'];
    $recipe_name = $_POST['recipe_name'];
    $type = $_POST['type'];
    $difficulty = $_POST['difficulty'];
    $duration = $_POST['duration'];
    $country = $_POST['country'];
    $ingredient = $_POST['ingredient'];
    $cooking_method = $_POST['cooking_method'];
    $existing_img = $_POST['existing_img'];

    // Handle image upload
    if (isset($_FILES['recipe_img']) && $_FILES['recipe_img']['error'] === UPLOAD_ERR_OK) {
        $img_tmp = $_FILES['recipe_img']['tmp_name'];
        $img_name = basename($_FILES['recipe_img']['name']);
        $target_dir = "uploads/";

        // Make sure uploads directory exists
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $target_file = $target_dir . time() . "_" . $img_name;
        move_uploaded_file($img_tmp, $target_file);
        $recipe_img = $target_file;
    } else {
        $recipe_img = $existing_img;
    }

    $query = "UPDATE recipe SET recipe_name=?, type=?, difficulty=?, duration=?, country=?, ingredient=?, cooking_method=?, recipe_img=? WHERE recipe_id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssssssi", $recipe_name, $type, $difficulty, $duration, $country, $ingredient, $cooking_method, $recipe_img, $recipe_id);

    if ($stmt->execute()) {
        echo "<script>alert('Recipe updated successfully.'); window.location.href='recipe_edit.php';</script>";
    } else {
        echo "<script>alert('Failed to update recipe.'); history.back();</script>";
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='recipe_edit.php';</script>";
}
?>
