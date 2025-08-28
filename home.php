<?php
    include("dbconnection.php");
    $query = "SELECT r.*, u.firstname, u.lastname, u.role, COUNT(s.share_id) AS share_count
                FROM recipe r
                JOIN users u ON r.user_id = u.user_id
                LEFT JOIN recipe_share s ON r.recipe_id = s.recipe_id
                GROUP BY r.recipe_id
                ORDER BY share_count DESC
                LIMIT 4;
                ";

    $result = mysqli_query($conn, $query);
    $num_rows = mysqli_num_rows($result);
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
<body>
    <?php include('header.php') ?>
<div class="intro-1">
    <div class="intro-1-txt">
        <h1>Welcome To Sizzle Twist</h1>
        <p>Welcome to FoodFusion, where flavors meet creativity! Explore a world of unique, mouthwatering dishes that blend traditional favorites with bold, modern twists. Whether you’re here for a quick bite or a full culinary experience, we promise to ignite your taste buds with every meal. Dive in and savor the fusion!</p>
    </div>
    <div class="slide_show carousel-container">
        <div id="manualCarousel" class="carousel slide" data-bs-ride="false">
            <!-- Indicators/dots -->
            <div class="carousel-indicators">
            <button type="button" data-bs-target="#manualCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#manualCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#manualCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>

            <!-- Slides -->
            <div class="carousel-inner slide_img">
            <div class="carousel-item active">
                <img src="img/slide1.jpg" class="d-block w-100" alt="Slide 1">
            </div>
            <div class="carousel-item">
                <img src="img/slide2.jpg" class="d-block w-100" alt="Slide 2">
            </div>
            <div class="carousel-item">
                <img src="img/slide4.jpg" class="d-block w-100" alt="Slide 3">
            </div>
            </div>

            <!-- Arrows -->
            <button class="carousel-control-prev" type="button" data-bs-target="#manualCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#manualCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</div>

<!-- Pop up -->
<?php if (!$isLoggedIn): ?>
<div id="joinPopup" class="popup-overlay">
    <div id="popupContent" class="popup-content">
        <span class="close-btn" onclick="closeJoinPopup()">&times;</span>
        <h2>Join Us</h2>
        <form action="join_process.php" method="POST" class="join-form">
            <input type="text" name="firstname" placeholder="First Name" required>
            <input type="text" name="lastname" placeholder="Last Name" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="submit">Join</button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if ($show_welcome): ?>
<div id="welcomePopup" class="wel_pop">
  <div class="wel_pop_box">
    <h2>Welcome!</h2>
    <p>Have a Fun Community On Our Site😊</p>
    <button onclick="document.getElementById('welcomePopup').style.display='none'" class="btn btn-primary">OK</button>
  </div>
</div>
<?php endif; ?>
<!-- Cookie Consent Banner -->
<div id="cookieConsent" class="cookie-consent bg-dark text-white p-3 position-fixed bottom-0 w-100" style="display: none; z-index: 1001;">
  <div class="d-flex justify-content-between align-items-center container">
    <p class="mb-0">🍪 This website uses cookies to ensure you get the best experience.</p>
    <button id="acceptCookie" class="btn btn-light btn-sm">Got it!</button>
  </div>
</div>

<!-- Script to handle cookie consent -->
<script>
  const cookieKey = "cookieConsentAccepted";
  const expirationHours = 10;

  // Check if consent has expired or not
  function hasCookieConsentExpired() {
    const stored = localStorage.getItem(cookieKey);
    if (!stored) return true;

    try {
      const data = JSON.parse(stored);
      const now = new Date().getTime();
      const storedTime = new Date(data.timestamp).getTime();
      const diffInHours = (now - storedTime) / (1000 * 60 * 60);
      return diffInHours > expirationHours;
    } catch (e) {
      // If corrupted or invalid data, treat as expired
      return true;
    }
  }

  // Show banner if expired
  document.addEventListener("DOMContentLoaded", function () {
    if (hasCookieConsentExpired()) {
      document.getElementById("cookieConsent").style.display = "block";
    }

    // Accept and store consent
    document.getElementById("acceptCookie").onclick = function () {
      const now = new Date();
      localStorage.setItem(cookieKey, JSON.stringify({
        accepted: true,
        timestamp: now.toISOString()
      }));
      document.getElementById("cookieConsent").style.display = "none";
    };
  });
</script>


<!-- //// -->

<section class="main2_sec">
    <div class="menu_div">
        <h2>Explore Our Menu</h2>
        <div class="menu_intro">
            <h3>Italian menu</h3>
            <p>Savor bold spices, embrace delicate nuances - an exotic culinary journey</p>
        </div>
        <div class="menu_intro">
            <h3>Mediterranean menu</h3>
            <p>Sun-kissed flavors and Mediterranean charm, a culinary voyage along the azure shores.</p>
        </div>
        <div class="menu_intro">
            <h3>Asian menu</h3>
            <p>A taste of Italy's bella vita - handcrafted classics and culinary amore in every bite.</p>
        </div>
    </div>
    <div class="menu_img_list">
    <div class="menu_img menu_img1">
        <div class="menu_txt">
            <h3>Gourmet Gala</h3>
            <p>A culinary journey of sophistication and flavor, designed to impress.</p>
            <a href="recipe.php">See Menu</a>
        </div>
    </div>
    <div class="menu_img menu_img2">
        <div class="menu_txt">
            <h3>Savory Soirée</h3>
            <p>Elevate your event with tantalizing treats and savory sensations.</p>
            <a href="recipe.php">See Menu</a>
        </div>
    </div>
    <div class="menu_img menu_img3">
        <div class="menu_txt">
            <h3>Delectable Delights</h3>
            <p>Satisfy every craving with our irresistible selection of dishes.</p>
            <a href="recipe.php">See Menu</a>
        </div>
    </div>
    <div class="menu_img menu_img4">
        <div class="menu_txt">
            <h3>Fusion Flavors Fest</h3>
            <p>Explore a fusion of bold flavors, creating an unforgettable dining experience.</p>
            <a href="recipe.php">See Menu</a>
        </div>
    </div>
</div>

</section>
<h2 class="po_recp">Popular Recipes</h2>
<div class="recipe_list d-flex flex-wrap justify-content-center" id="recipeContainer">
<?php
    for ($i = 0; $i < $num_rows; $i++) {
        $record = mysqli_fetch_assoc($result);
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
</div><hr>
<div class="cul_intro">
    <h1>Culinary Trends</h1>
    <div class="cul_lists">
        <?php
        $culinary_qy = "SELECT * FROM culinary WHERE role = 'culinary' LIMIT 2";
        $result_cul = mysqli_query($conn, $culinary_qy);
            for ($i = 0; $i < mysqli_num_rows($result_cul); $i++) {
                $cul = mysqli_fetch_assoc($result_cul);
                $cul_id = $cul["cul_id"];?>
            <div class="cul_item">
                <div class="cul_video">
                    <?php
                        $videoUrl = trim($cul["video_link"]);
                        $videoId = "";

                        // Extract video ID from URL
                        if (preg_match('/(?:v=|\/)([a-zA-Z0-9_-]{11})/', $videoUrl, $matches)) {
                            $videoId = $matches[1];
                        }

                        if ($videoId) {
                            echo "<iframe src='https://www.youtube.com/embed/$videoId' frameborder='0' allowfullscreen></iframe>";
                        } else {
                            echo "<p style='color: red;'>Invalid YouTube link: " . htmlspecialchars($videoUrl) . "</p>";
                        }
                    ?>
                </div>
                <div class="cul_detail">
                    <img src="<?php echo htmlspecialchars($cul["recipe_photo"]); ?>" alt="<?php echo htmlspecialchars($cul["culinary_name"]); ?> Photo">
                    <h3><?php echo htmlspecialchars($cul["culinary_name"]); ?> <span>Tutorial</span></h3>
                    <a href="#" 
                        class="btn view-card-btn" 
                        data-photo="<?php echo htmlspecialchars($cul['recipe_photo']); ?>" 
                        data-name="<?php echo htmlspecialchars($cul['culinary_name']); ?>" 
                        data-desc="<?php echo htmlspecialchars($cul['description']); ?>" 
                        data-method="<?php echo htmlspecialchars($cul['quick_method']); ?>">
                        View Card
                    </a>
                    <?php echo "<a href='vd_down.php?id=$cul_id' class='btn'>Download PDF</a>"; ?>
                </div>
            </div>
        <?php
            }
        ?>
    </div>
</div>

<!-- Modal Popup -->
        <div class="modal fade" id="culinaryCardModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content p-4 rounded-4 shadow-lg">
            <div class="modal-header border-0">
                <h3 class="modal-title w-100 text-center text-primary" id="cardModalTitle"></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <!-- Image -->
                <div class="text-center mb-4">
                <img id="cardPhoto" src="" alt="Culinary Photo" class="img-fluid rounded shadow-sm">
                </div>
                <!-- Description -->
                <h5 class="fw-bold border-bottom pb-2 mb-3 text-dark">Description</h5>
                <p id="cardDescription" class="text-muted"></p>

                <!-- Cooking Method -->
                <h5 class="fw-bold border-bottom pb-2 mb-3 text-dark">Quick Method</h5>
                <ul id="cardMethod" class="list-group list-group-flush"></ul>
            </div>
            </div>
        </div>
        </div>
<div class="event_div">
    <h1>Upcoming Events</h1>
    <div class="event_list">
        <div class="event_card">
            <img src="img/FusionFeastLive.jpg" alt="Fusion Feast Live Event Photo">
            <div class="event_detail">
                <h3>Fusion Feast Live</h3>
                <p><strong>Date & Time: </strong>15-08-2025 (4:00 PM to 6:00 PM)</p>
                <p>To bring together food lovers, home cooks, and fusion cuisine fans in an interactive experience that blends education, creativity, and flavor.</p>
                <a href="#">Register Now</a>
            </div>
        </div>
                <div class="event_card">
            <img src="img/GlobalGrainsWorkshop.jpg" alt="Global Grains Workshop Event Photo">
            <div class="event_detail">
                <h3>Global Grains Workshop</h3>
                <p><strong>Date & Time: </strong>10-09-2025 (3:00 PM to 5:30 PM)</p>
                <p>"Learn to cook fusion-style grain bowls using rice, quinoa, millet, and couscous from diverse culinary traditions."</p>
                <a href="#">Register Now</a>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php') ?>

<!-- Bootstrap 5.0.2 JS Bundle CDN (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/javascript.js"></script>
    
</body>
</html>