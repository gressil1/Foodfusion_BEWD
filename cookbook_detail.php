<?php
include("dbconnection.php");

if (!isset($_GET['id'])) {
    echo "<p>No cookbook selected.</p>";
    exit();
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM cookbooks WHERE id = $id");

if (!$row = mysqli_fetch_assoc($result)) {
    echo "<p>Cookbook not found.</p>";
    exit();
}

$ingredients = explode("/", $row['ingredients']);
$methods = explode("/", $row['methods']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($row['title']) ?> - Cookbook Detail</title>
    <link rel="stylesheet" href="css/style.css?<?php echo time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
<?php include("header.php"); ?>
<div class="container mt-4 cook_detail">
    <a href="cookbooks.php" class="btn btn-secondary mb-3">&larr; Back to Cookbooks</a>
    <div class="card shadow p-4">
        <?php if ($row['book_img']): ?>
            <img src="<?= $row['book_img'] ?>" alt="Cookbook Image" class="cookbook_detail_img">
        <?php endif; ?>

        <h2><?= htmlspecialchars($row['title']) ?></h2>
        <div class="mb-2">
            <span class="badge bg-primary"><?= $row['type'] ?></span>
            <span class="badge bg-success"><?= $row['cuisine'] ?></span>
            <span class="badge bg-warning text-dark"><?= $row['difficulty'] ?></span>
            <span class="badge bg-info text-dark"><?= $row['cooking_time'] ?></span>
        </div>

        <p class="mt-3"><strong>Description:</strong><br><?= nl2br(htmlspecialchars($row['description'])) ?></p>

        <h4 class="mt-4">Ingredients</h4>
        <ul>
            <?php foreach ($ingredients as $item): ?>
                <li><?= htmlspecialchars(trim($item)) ?></li>
            <?php endforeach; ?>
        </ul>

        <h4 class="mt-4">Method</h4>
        <ol>
            <?php foreach ($methods as $step): ?>
                <li><?= htmlspecialchars(trim($step)) ?></li>
            <?php endforeach; ?>
        </ol>
        <h4 class="mt-4">Reviews & Comments</h4>
        <?php
        $comments = mysqli_query($conn, "SELECT c.comment, c.rating, u.*, c.created_at
            FROM cookbook_comments c
            JOIN users u ON c.user_id = u.user_id
            WHERE c.cookbook_id = $id
            ORDER BY c.created_at DESC");

        if (mysqli_num_rows($comments) > 0) {
            while ($com = mysqli_fetch_assoc($comments)) {
                echo "<div class='border p-3 mb-3 rounded bg-light'>";
                echo "<strong><img class='cmt_img' src=\"" . htmlspecialchars($com['profile']) . "\" alt=\"Profile\"> " . 
                            htmlspecialchars($com['firstname'] . ' ' . $com['lastname']) . 
                            "</strong> (" . htmlspecialchars($com['created_at']) . ")";
                echo "<div style='color: gold;'>" . str_repeat("★", $com['rating']) . str_repeat("☆", 5 - $com['rating']) . "</div>";
                echo "<p>" . nl2br(htmlspecialchars($com['comment'])) . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p>No comments yet. Be the first to comment!</p>";
        }
        ?>
    </div>
</div>
<?php include("footer.php"); ?>
</body>
</html>
