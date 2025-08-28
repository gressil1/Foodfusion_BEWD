<?php
    include("dbconnection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="css/style.css?<?php echo time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
    <?php include('header.php') ?>

    <?php include('profile_card.php') ?>
    <?php 
      $shared = "SELECT
                  rs.share_id,
                  rs.share_date,
                  r.*,
                  u_orig.*
                  FROM recipe_share rs
                  JOIN recipe r       ON rs.recipe_id = r.recipe_id
                  JOIN users u_orig   ON r.user_id = u_orig.user_id
                  WHERE rs.shared_by = ?
                  ORDER BY rs.share_date DESC";
      $stmt = $conn->prepare("$shared");
      $stmt->bind_param("i", $u_id);
      $stmt->execute();
      $result2 = $stmt->get_result();
      $num_rows = mysqli_num_rows($result2);
    ?>
    <div class="recipe_list d-flex flex-wrap justify-content-center" id="recipeContainer">
      <h3 class="shared_hd">Favourite Recipes</h3>
      <?php
        for ($i = 0; $i < $num_rows; $i++) {
            $record =mysqli_fetch_assoc($result2);
            $rep_id = $record["recipe_id"];
            $name = strtolower($record["recipe_name"]);
            $rol = strtolower($record["role"]);
            $type = strtolower($record["type"]);
            $country = strtolower($record["country"]);
            $poster = strtolower($record["firstname"] . " " . $record["lastname"]);
            $shared_id = $record["share_id"];
            $shared_date = $record["share_date"];
        ?>
            <div class="recipe_card"
                data-name="<?php echo $name; ?>"
                data-type="<?php echo $type; ?>"
                data-country="<?php echo $country; ?>"
                data-poster="<?php echo $poster; ?>">
            <div class="recipe_img">
                <img src="<?= htmlspecialchars($record["recipe_img"]) ?>" alt="<?= htmlspecialchars($record["recipe_name"]) ?>">
            </div>
            <p class="rep_name"><strong><?= htmlspecialchars($record["recipe_name"]) ?></strong> (<?php echo htmlspecialchars($record["type"]) ?>)</p>
            <p>Posted by: <span><?= htmlspecialchars($record["firstname"] . " " . $record["lastname"]) ?></span> (<?php echo htmlspecialchars($rol); ?>)</p>
            <p>Country: <span><?= htmlspecialchars($record["country"]) ?></span></p>
            <p>Posted Date: <span><?= htmlspecialchars($record["post_date"]) ?></span></p>
            <p>Shared Date: <span><?php echo htmlspecialchars($shared_date);?></span></p>
            <div class="btn_rep">
                <a class="detail_btn" href='recipe_detail.php?id=<?php echo $rep_id; ?>'>More Detail</a>
                <a class="shar_btn" href="delete_shared.php?id=<?php echo $shared_id;?>"><i class="fa-solid fa-xmark"></i> Remove</a>
            </div>
            </div>
        <?php } ?>
    </div>

<?php include('footer.php') ?>
<!-- Bootstrap 5.0.2 JS Bundle CDN (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/javascript.js"></script>
</body>
</html>