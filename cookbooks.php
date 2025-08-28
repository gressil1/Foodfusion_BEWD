<?php
session_start();
include("dbconnection.php");

// CREATE COOKBOOK
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_cookbook'])) {
    $title = $_POST['title'];
    $type = $_POST['type'];
    $cuisine = $_POST['cuisine'];
    $difficulty = $_POST['difficulty'];
    $cooking_time = $_POST['cooking_time'];
    $description = $_POST['description'];
    $ingredients = $_POST['ingredients'];
    $methods = $_POST['methods'];
    $user_id = $_SESSION['u_id'];
    $book_img = "";

    // Upload image
    if (isset($_FILES['book_img']) && $_FILES['book_img']['error'] == 0) {
        $target_dir = "upload/cookbook/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $book_img = $target_dir . time() . "_" . basename($_FILES["book_img"]["name"]);
        move_uploaded_file($_FILES["book_img"]["tmp_name"], $book_img);
    }

    $stmt = $conn->prepare("INSERT INTO cookbooks (title, type, cuisine, difficulty, cooking_time, description, ingredients, methods, book_img, created_at, user_id)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)");
    $stmt->bind_param("sssssssssi", $title, $type, $cuisine, $difficulty, $cooking_time, $description, $ingredients, $methods, $book_img, $user_id);
    $stmt->execute();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// POST COMMENT
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_comment'])) {
    $cookbook_id = $_POST['cookbook_id'];
    $user_id = $_SESSION['u_id'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    $rating = intval($_POST['rating']);

    $stmt = $conn->prepare("INSERT INTO cookbook_comments (cookbook_id, user_id, comment, rating) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iisi", $cookbook_id, $user_id, $comment, $rating);
    $stmt->execute();
    header("Location: " . $_SERVER['PHP_SELF'] . "?cookbook_id=" . $cookbook_id);
    exit();

}

// FETCH cookbooks
$cookbooks = mysqli_query($conn, "SELECT * FROM cookbooks ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="css/style.css?<?php echo time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <?php include"header.php";?>
    <?php
        if($isLoggedIn){
    ?>
<div class="container cookbook_div">
        
    <!-- ADD COOKBOOK -->
        <div class="add-form">
        <h2>Post a Cookbook</h2>
        <form method="post" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Cookbook Title" required>
            <select name="type" required>
                <option value="">Select Type</option>
                <option>Breakfast</option>
                <option>Lunch</option>
                <option>Dinner</option>
                <option>Dessert</option>
                <option>Snack</option>
            </select>
            <input type="text" name="cuisine" placeholder="Cuisine" required>
            <select name="difficulty" required>
                <option value="">Difficulty</option>
                <option>Easy</option>
                <option>Medium</option>
                <option>Hard</option>
            </select>
            <input type="text" name="cooking_time" placeholder="e.g. 30 mins" required>
            <textarea name="description" placeholder="Short Description" required></textarea>
            <textarea name="ingredients" placeholder="Ingredients" required></textarea>
            <textarea name="methods" placeholder="Cooking Method" required></textarea>
            <input type="file" name="book_img" accept="image/*">
            <input type="submit" name="create_cookbook" value="Post Cookbook" class="btn">
        </form>
    </div>

    <!-- SHOW COOKBOOK CARDS -->
     <h1>Community Cook Books</h1>
    <div class="cookbook-grid">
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
                        <textarea class="cmt_txt" name="comment" placeholder="Write your comment..." required></textarea>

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
                            echo "<strong><img src=\"" . htmlspecialchars($com['profile']) . "\" alt=\"Profile\"> " . 
                            htmlspecialchars($com['firstname'] . ' ' . $com['lastname']) . 
                            "</strong> (" . htmlspecialchars($com['created_at']) . ")";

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
                                echo "<strong><img src=\"" . htmlspecialchars($com['profile']) . "\" alt=\"Profile\"> " . 
                                htmlspecialchars($com['firstname'] . ' ' . $com['lastname']) . 
                                "</strong> (" . htmlspecialchars($com['created_at']) . ")";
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
<?php include"footer.php";?>
<?php
        }
        else{
    ?>
    <div class="no_account">
        <h3>You Are using Guest Account!</h3>
        <p>To view and post cookbooks, reviews, and ratings, please log in or create an account.</p>
        <a href="register.php" class="btn btn-danger">Join Now</a>
    </div>
    <?php
        }
    ?>
<!-- JS to toggle comment box and star rating -->
<script src="js/javascript.js"></script>
<script src="js/filterscript.js"></script>
</body>
</html>
