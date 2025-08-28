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
    <?php
        $uid = $_GET["id"];
        $user_qy = "SELECT * FROM users WHERE user_id = $uid";
        $result_user = mysqli_query($conn,$user_qy);
        $users = mysqli_fetch_assoc($result_user);
        $profile = $users['profile'];
        $name = $users['firstname'];
        $lname = $users["lastname"];
        $email = $users["email"];
        $uname = $users["username"];
        $phone = $users["phone"];
        $fullname = $name.' '.$lname;
    ?>
    <div class="back_web">
      <a href="userlist.php"><i class="fa-solid fa-left-long"></i> Back</a>
    </div>
    <?php include('profile_card.php') ?>
   
    <div class="container cookbook_div">
        <!-- SHOW COOKBOOK CARDS -->
     <h1>Community Cook Books</h1>
    <div class="cookbook-grid">
        <?php $cookbooks = mysqli_query($conn, "SELECT * FROM cookbooks WHERE user_id = $uid ORDER BY created_at DESC");?>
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

<?php include('footer.php') ?>
<!-- Bootstrap 5.0.2 JS Bundle CDN (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/javascript.js"></script>
</body>
</html>