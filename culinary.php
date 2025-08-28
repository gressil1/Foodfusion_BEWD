 <?php
include("dbconnection.php");
session_start();

$culinary_qy = "SELECT * FROM culinary WHERE role = 'culinary'";
$result_cul = mysqli_query($conn, $culinary_qy);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Culinary Resources</title>
    <link rel="stylesheet" href="css/style.css?<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include("header.php");?>
        <div class="culinary_intro">
            <h1>Easy To Cook, Enjoy In Cooking</h1>
            <img src="img/sushi_culinary.png" alt="Culinary Intro">
            <img src="img/curlinary2.png" alt="Culinary Intro">
            <img src="img/culinary3.png" alt="Culinary Intro">
        </div>
        <h1 class="cul_hd">Culinary Resources</h1>
        <?php
            if(isset($_SESSION["role"]) && $_SESSION["role"]=="admin"){
                echo "<div class='btn_resource'><a href='resources_form.php' class='btn'>Add Resource</a></div>";
            }
        ?>
        <div class="cul_lists">
            <?php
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



    <?php include("footer.php");?>
    <script src="js/filterscript.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/javascript.js"></script>
</body>
</html>