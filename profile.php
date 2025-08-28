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
    <?php if($isLoggedIn){ ?>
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

        if($num_rows == 0){
            echo "<h3 class='no_record'>There is no Favourite List!</h3>";
        }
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
    <?php if($_SESSION["role"]=="user"){
        
     ?>
    <div class="container cookbook_div">
        <!-- SHOW COOKBOOK CARDS -->
     <h1>Community Cook Books</h1>
    <div class="cookbook-grid">
        <?php $cookbooks = mysqli_query($conn, "SELECT * FROM cookbooks WHERE user_id = $u_id ORDER BY created_at DESC");?>
        <?php $num_cook = mysqli_num_rows($cookbooks);
        if($num_cook == 0){
            echo "<h3 class='no_record'>No Record Found!</h3>";
        } ?>
        <?php while ($row = mysqli_fetch_assoc($cookbooks)) { ?>
            <div class="cookbook-card">
                <?php if ($row['book_img']) { ?>
                    <img src="<?= $row['book_img'] ?>" alt="Cookbook Image">
                <?php } ?>
                <div class="card-body">
                    <h3><?= htmlspecialchars($row['title']) ?></h3>
                    <div>
                        <span class="tag"><?= $row['type'] ?></span>
                        <span class="tag"><?= $row['cuisine'] ?></span>
                        <span class="tag"><?= $row['difficulty'] ?></span>
                        <span class="tag"><?= $row['cooking_time'] ?></span>
                    </div>
                    <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>
                </div>

                <!-- Toggle Comment Button -->
                 <a href="cookbook_detail.php?id=<?= $row['id'] ?>" class="btn btn-info">Show Detail</a>
                <button type="button" class="btn toggle-comment">Give Review / Comment</button>

                <!-- COMMENT FORM (Hidden by default) -->
                <div class="comment-box" style="display: none;">
                    <form method="post">
                        <input type="hidden" name="cookbook_id" value="<?= $row['id'] ?>">
                        <textarea name="comment" placeholder="Write your comment..." required></textarea>

                        <div class="rating-stars">
                            <input type="hidden" name="rating" class="rating-value" value="0">
                            <span class="star" data-value="1">&#9734;</span>
                            <span class="star" data-value="2">&#9734;</span>
                            <span class="star" data-value="3">&#9734;</span>
                            <span class="star" data-value="4">&#9734;</span>
                            <span class="star" data-value="5">&#9734;</span>
                        </div>

                        <input type="submit" name="submit_comment" value="Submit Comment" class="btn">
                    </form>
                </div>

                <!-- SHOW COMMENTS -->
                <div class="all-comments">
                    <h4>Reviews:</h4>
                    <?php
                        $cid = $row['id'];

                        // Get the latest comment
                        $latest_comment = mysqli_query($conn, "SELECT c.comment, c.rating, u.*, c.created_at
                            FROM cookbook_comments c
                            JOIN users u ON c.user_id = u.user_id
                            WHERE c.cookbook_id = $cid
                            ORDER BY c.created_at DESC
                            LIMIT 1");

                        if ($com = mysqli_fetch_assoc($latest_comment)) {
                            echo "<div class='comment'>";
                            echo "<strong>" . htmlspecialchars($com['firstname'].' '.$com['lastname'])  . "</strong> (" . $com['created_at'] . ")";
                            echo "<div class='stars'>" . str_repeat("★", $com['rating']) . str_repeat("☆", 5 - $com['rating']) . "</div>";
                            echo "<p>" . nl2br(htmlspecialchars($com['comment'])) . "</p>";
                            echo "</div>";
                        }

                        // Get remaining (older) comments
                        $more_comments = mysqli_query($conn, "SELECT c.comment, c.rating, u.*, c.created_at
                            FROM cookbook_comments c
                            JOIN users u ON c.user_id = u.user_id
                            WHERE c.cookbook_id = $cid
                            ORDER BY c.created_at DESC
                            LIMIT 100 OFFSET 1");

                        if (mysqli_num_rows($more_comments) > 0) {
                            echo "<div class='more-comments' style='display: none;'>";
                            while ($com = mysqli_fetch_assoc($more_comments)) {
                                echo "<div class='comment'>";
                                echo "<strong>" . htmlspecialchars($com['firstname'].' '.$com['lastname'])  . "</strong> (" . $com['created_at'] . ")";
                                echo "<div class='stars'>" . str_repeat("★", $com['rating']) . str_repeat("☆", 5 - $com['rating']) . "</div>";
                                echo "<p>" . nl2br(htmlspecialchars($com['comment'])) . "</p>";
                                echo "</div>";
                            }
                            echo "</div>";
                            echo "<button class='btn show-more-btn'>Show More Comments</button>";
                        }
                    ?>
                </div>
            </div>
        <?php } ?>
    </div>
    </div>
    <?php
    }
    if($_SESSION["role"]=="chef"){?>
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
        $recipe_qy = "SELECT * FROM recipe WHERE user_id = $u_id";
        $result2 = mysqli_query($conn, $recipe_qy);
        while ($row = mysqli_fetch_assoc($result2)) {
            echo "<tr class='recipe-row'>";
            echo "<td>" . $row['recipe_id'] . "</td>";
            echo "<td><img src='" . htmlspecialchars($row['recipe_img']) . "' alt='recipe'></td>";
            echo "<td class='recipe-name'>" . htmlspecialchars($row['recipe_name']) . "</td>";
            echo "<td class='recipe-type'>" . htmlspecialchars($row['type']) . "</td>";
            echo "<td>" . htmlspecialchars($row['difficulty']) . "</td>";
            echo "<td>
            <a href='detail_chef.php?id=".$row["recipe_id"]."' class='btn btn-sm'>View Detail</a>
            <a href='recipe_edit_chef.php?id=" . $row['recipe_id'] . "' class='btn btn-sm btn-primary'>Edit</a>
            <a href='delete_rep.php?id=".$row["recipe_id"]."' class='btn btn-sm btn-danger'>Delete</a></td>";
            echo "</tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
    <?php }
    }
    else{
        echo "<script>
        alert('Login First!');
        window.location.href='login.php';</script>";
    }
    ?>

<?php include('footer.php') ?>
<!-- Bootstrap 5.0.2 JS Bundle CDN (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/javascript.js"></script>
</body>
</html>