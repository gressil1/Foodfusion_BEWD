<?php
include("dbconnection.php");
session_start();

$edu_query = "SELECT * FROM culinary WHERE role = 'educational'";
$result_edu = mysqli_query($conn, $edu_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Educational Resources</title>
  <link rel="stylesheet" href="css/style.css?<?php echo time(); ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include("header.php"); ?>

<div class="education_intro text-center py-4 bg-light">
  <h1>Educational Resources</h1>
</div>
<?php
    if(isset($_SESSION["role"]) && $_SESSION["role"]=="admin"){
        echo "<div class='btn_resource'><a href='resources_form.php' class='btn'>Add Resource</a></div>";
    }
?>
<div class="container py-4">
    
  <div class="education_sec">
    <?php
      while ($edu = mysqli_fetch_assoc($result_edu)) {
        $video = $edu['video_link'];
        $cul_id = $edu["cul_id"];
        $videoId = "";

        // Check if it's a YouTube URL
        $isYouTube = preg_match('/(?:v=|\/)([a-zA-Z0-9_-]{11})/', $video, $matches);
        if ($isYouTube) {
          $videoId = $matches[1];
        }

        echo "<div class='education_div'>";
        echo "<div class='edu_card'>";

        // VIDEO Section
        $videoPath = __DIR__ . '/' . $video;

        if ($isYouTube && $videoId) {
            echo "<div class='iframe'>
                    <iframe src='https://www.youtube.com/embed/$videoId' frameborder='0' allowfullscreen></iframe>
                </div>";
        } elseif (!empty($video) && file_exists($videoPath)) {
            echo "<video src='$video' controls>
                </video>";
        } else {
            echo "<p class='text-danger'>Video not found or unsupported format.</p>";
        }


        // Content Info
        echo "<h4>" . htmlspecialchars($edu['culinary_name']) . "</h4>";
        echo "<p class='text-muted'>" . htmlspecialchars($edu['description']) . "</p>";

        // Button Logic
        if ($isYouTube && $videoId) {
          echo "<a href='https://www.youtube.com/watch?v=$videoId' target='_blank' class='btn btn-primary btn_vd'><i class='fab fa-youtube'></i> Watch on YouTube</a>";
        } elseif (file_exists($video)) {
          echo "<a href='local_vd_down.php?id=$cul_id' download class='btn btn-success btn_vd'><i class='fa fa-download'></i> Download Video</a>";
        } ?>
        <div class="btn_edu">
            <a href="#" 
            class="btn view-card-btn" 
            data-photo="<?php echo htmlspecialchars($edu['recipe_photo']); ?>" 
            data-name="<?php echo htmlspecialchars($edu['culinary_name']); ?>" 
            data-desc="<?php echo htmlspecialchars($edu['description']); ?>" 
            data-method="<?php echo htmlspecialchars($edu['quick_method']); ?>">
            View Card
        </a>
        <?php echo "<a href='vd_down.php?id=$cul_id' class='btn'>Download PDF</a>"; ?>
        </div>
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

    <?php include("footer.php");?>
    <script src="js/filterscript.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/javascript.js"></script>
</body>
</html>
