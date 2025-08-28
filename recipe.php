    <?php
    include("dbconnection.php");
    session_start();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Home Page</title>
    <link rel="stylesheet" href="css/style.css?<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    </head>
    <body>

    <?php include('header.php') ?>

    <?php
    $role = $_SESSION["role"] ?? 'guest';
    $u_id = $_SESSION["user_id"] ?? '';

    // Fetch recipes
    $query = "SELECT r.*, u.firstname, u.lastname,u.role 
            FROM recipe r 
            JOIN users u ON r.user_id = u.user_id 
            ORDER BY r.post_date DESC";

    $result = mysqli_query($conn, $query);
    $num_rows = mysqli_num_rows($result);

    // Store all rows temporarily for filtering dropdowns
    $recipe_data = [];
    for ($i = 0; $i < $num_rows; $i++) {
        $recipe_data[] = mysqli_fetch_assoc($result);
    }

    // Get data from Recipe(Type and Country)
    $types = [];
    $countries = [];
    $difficulties = [];
    for ($i = 0; $i < count($recipe_data); $i++) {
        $t = $recipe_data[$i]["type"];
        $c = $recipe_data[$i]["country"];
        $d = $recipe_data[$i]["difficulty"];
        if (!in_array($t, $types)) $types[] = $t;
        if (!in_array($c, $countries)) $countries[] = $c;
        if(!in_array($d,$difficulties))$difficulties[]=$d;
    }    ?>
    <!-- Filter Bar -->
     
    <div class="filter-bar">
        <h2 class="text-center mt-4">All Recipes</h2>
    <input type="text" id="searchInput" placeholder="Search by name, type, or posted name...">
    <select id="typeFilter">
        <option value="">All Types</option>
        <?php for ($i = 0; $i < count($types); $i++): ?>
        <option value="<?= strtolower($types[$i]) ?>"><?= htmlspecialchars($types[$i]) ?></option>
        <?php endfor; ?>
    </select>
    <select id="countryFilter">
        <option value="">All Countries</option>
        <?php for ($i = 0; $i < count($countries); $i++): ?>
        <option value="<?= strtolower($countries[$i]) ?>"><?= htmlspecialchars($countries[$i]) ?></option>
        <?php endfor; ?>
    </select>
    <select id="diffFilter">
        <option value="">All Difficulty</option>
        <?php for ($i = 0; $i < count($difficulties); $i++): ?>
        <option value="<?= strtolower($difficulties[$i]) ?>"><?= htmlspecialchars($difficulties[$i]) ?></option>
        <?php endfor; ?>
    </select>
    </div>

    <!-- Post Recipe Button and Form -->
    <?php if ($role == "admin" || $role == "chef"): ?>
    <div class="post-recipe-wrapper">
        <button id="toggleButton" onclick="toggleForm()"><i class="fa-solid fa-plus"></i></button>
    </div>

        <form id="recipeForm" class="modal-form" action="add_recipe.php" method="POST" enctype="multipart/form-data">
        <h4 class="mb-3">Post New Recipe</h4>

        <div class="form-row">
            <input type="text" name="recipe_name" placeholder="Recipe Name" required>
            <input type="text" name="type" placeholder="Type (e.g. Breakfast)" required>
        </div>

        <div class="form-row">
            <input type="text" name="duration" placeholder="Duration" required>
            <input type="text" name="country" placeholder="Country" required>
        </div>

        <div class="form-row">
            <input type="file" name="recipe_img" required>
            <input type="date" name="post_date" value="<?php echo date('Y-m-d') ?>" readonly>
        </div>

        <textarea name="ingredient" placeholder="Ingredients..." required></textarea>
        <textarea name="method" placeholder="Cooking Method..." required></textarea>
        <select name="diff" id="">
            <option value="easy">Easy</option>
            <option value="medium">Medium</option>
            <option value="difficult">Difficult</option>
        </select>
        <input type="hidden" name="postid" value="<?php echo htmlspecialchars($uid); ?>">

        <div class="rep_btn">
            <button type="submit" name="post">Post Recipe</button>
            <label>Post by <a href="profile.php"><?php echo htmlspecialchars($fullname); ?></a></label>
        </div>
        </form>

    <?php endif; ?>

    <!-- Recipe List -->
    
    <div class="recipe_list d-flex flex-wrap justify-content-center" id="recipeContainer">
    <?php
        for ($i = 0; $i < $num_rows; $i++) {
            $record = $recipe_data[$i];
            $rep_id = $record["recipe_id"];
            $name = strtolower($record["recipe_name"]);
            $rol = strtolower($record["role"]);
            $type = strtolower($record["type"]);
            $country = strtolower($record["country"]);
            $difficulty = strtolower($record["difficulty"]);
            $poster = strtolower($record["firstname"] . " " . $record["lastname"]);
    ?>
        <div class="recipe_card"
            data-name="<?php echo $name; ?>"
            data-type="<?php echo $type; ?>"
            data-country="<?php echo $country; ?>"
            data-diff = "<?php echo $difficulty;?>"
            data-poster="<?php echo $poster; ?>">
        <div class="recipe_img">
            <img src="<?= htmlspecialchars($record["recipe_img"]) ?>" alt="<?= htmlspecialchars($record["recipe_name"]) ?>">
        </div>
        <p class="rep_name"><strong><?= htmlspecialchars($record["recipe_name"]) ?></strong> (<?php echo htmlspecialchars($record["type"]) ?>)</p>
        <p>Posted by: <span><?= htmlspecialchars($record["firstname"] . " " . $record["lastname"]) ?></span> (<?php echo htmlspecialchars($rol); ?>)</p>
        <p>Country: <span><?= htmlspecialchars($record["country"]) ?></span></p>
        <p>Posted Date: <span><?= htmlspecialchars($record["post_date"]) ?></span></p>
        <p>Difficulty: <span><?php echo htmlspecialchars($record["difficulty"]);?></span></p>
        <div class="btn_rep">
            <a class="detail_btn" href='recipe_detail.php?id=<?php echo $rep_id; ?>'>More Detail</a>
            <a class="shar_btn" href="share_recipe.php?id=<?php echo $rep_id;?>"><i class="fa-regular fa-heart"></i> Add to Favourite</a>
        </div>
        </div>
    <?php } ?>
    </div>

    <?php include('footer.php') ?>
    <script src="js/filterscript.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/javascript.js"></script>

    </body>
    </html>
