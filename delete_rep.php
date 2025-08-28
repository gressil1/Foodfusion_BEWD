<?php
include("dbconnection.php");

if (isset($_GET['id'])) {
    $recipe_id = $_GET['id'];

    // Delete from recipe_share
    $deleteShare = "DELETE FROM recipe_share WHERE recipe_id = $recipe_id";
    mysqli_query($conn, $deleteShare);

    // Delete from recipe
    $deleteRecipe = "DELETE FROM recipe WHERE recipe_id = $recipe_id";
    mysqli_query($conn, $deleteRecipe);

    echo "<script>
        alert('Recipe records have been deleted!');
        window.history.back();
    </script>";
} else {
    echo "No recipe ID provided.";
}
?>
