<?php
session_start();
include("dbconnection.php");

if (isset($_POST['upload'])) {

    // Sanitize inputs
    $culinary_name = mysqli_real_escape_string($conn, $_POST['culinary_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $quick_method = mysqli_real_escape_string($conn, $_POST['quick_method']);
    $role = $_POST["role"];
    $video_type = $_POST['video_type'];

    // Set upload directories
    $imgDir = "upload/culinary/";
    $videoDir = "upload\culinary\videos";
    $pdfDir = "upload/culinary/";

    // Create dirs if not exist
    if (!file_exists($imgDir)) mkdir($imgDir, 0777, true);
    if (!file_exists($videoDir)) mkdir($videoDir, 0777, true);
    if (!file_exists($pdfDir)) mkdir($pdfDir, 0777, true);

    // Recipe Photo Upload
    $recipe_photo = '';
    if ($_FILES['recipe_photo']['name']) {
        $imgName = time() . "_" . basename($_FILES['recipe_photo']['name']);
        $imgPath = $imgDir . $imgName;
        if (move_uploaded_file($_FILES['recipe_photo']['tmp_name'], $imgPath)) {
            $recipe_photo = $imgPath;
        }
    }

    // Video Link Handling
    $video_link = '';
    if ($video_type === 'youtube') {
        $video_link = mysqli_real_escape_string($conn, $_POST['youtube_link']);
    } elseif ($video_type === 'local' && $_FILES['local_video']['name']) {
        $vidName = time() . "_" . basename($_FILES['local_video']['name']);
        $vidPath = $videoDir . $vidName;
        if (move_uploaded_file($_FILES['local_video']['tmp_name'], $vidPath)) {
            $video_link = $vidPath;
        }
    }

    // PDF Upload
    $culinary_pdf = '';
    if ($_FILES['culinary_pdf']['name']) {
        $pdfName = time() . "_" . basename($_FILES['culinary_pdf']['name']);
        $pdfPath = $pdfDir . $pdfName;
        if (move_uploaded_file($_FILES['culinary_pdf']['tmp_name'], $pdfPath)) {
            $culinary_pdf = $pdfPath;
        }
    }

    // Insert into DB
    $insert_q = "INSERT INTO culinary 
        (culinary_name, recipe_photo, description, quick_method, video_link, culinary_pdf, role) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($insert_q);
    $stmt->bind_param("sssssss", $culinary_name, $recipe_photo, $description, $quick_method, $video_link, $culinary_pdf, $role);

    if ($stmt->execute()) {
        echo "<script>
            alert('Educational Resource Uploaded Successfully!');
            window.location.href='educational.php';
        </script>";
    } else {
        echo "<script>
            alert('Upload Failed. Please try again.');
            window.history.back();
        </script>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upload Educational Resource</title>
  <link rel="stylesheet" href="css/style.css?<?php echo time() ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <?php
if ($_SESSION["role"] != "admin") {
    echo "<script>
        alert('This is only for admin! Please login first.');
        window.location.href='login.php';
    </script>";
} else {
    ?>
    <div class="back_web">
      <a href="admin_panel.php"><i class="fa-solid fa-left-long"></i> Back To Website</a>
    </div>
<div class="container">
  <div class="form-section">
    <h2><i class="fas fa-upload"></i> Upload Educational Resource</h2>
    
    <form action="" method="POST" enctype="multipart/form-data">
      
      <!-- Culinary Name -->
      <div class="mb-3">
        <label for="culinary_name" class="form-label"><i class="fas fa-heading"></i> Title</label>
        <input type="text" class="form-control" name="culinary_name" id="culinary_name" required>
      </div>

      <!-- Recipe Photo -->
      <div class="mb-3">
        <label for="recipe_photo" class="form-label"><i class="fas fa-image"></i> Recipe Photo</label>
        <input type="file" class="form-control" name="recipe_photo" id="recipe_photo" accept="image/*" required>
      </div>

      <!-- Description -->
      <div class="mb-3">
        <label for="description" class="form-label"><i class="fas fa-align-left"></i> Description</label>
        <textarea class="form-control" name="description" id="description" rows="3" required></textarea>
      </div>

      <!-- Quick Method -->
      <div class="mb-3">
        <label for="quick_method" class="form-label"><i class="fas fa-bolt"></i> Quick Method</label>
        <textarea class="form-control" name="quick_method" id="quick_method" rows="3" required></textarea>
      </div>

      <!-- Video Type -->
      <div class="mb-3">
        <label for="video_type" class="form-label"><i class="fas fa-video"></i> Select Video Type</label>
        <select class="form-select" id="video_type" name="video_type" required>
          <option value="">-- Select --</option>
          <option value="youtube">YouTube Link</option>
          <option value="local">Upload Local Video</option>
        </select>
      </div>

      <!-- YouTube Video Input -->
      <div class="mb-3 hidden" id="youtube_input">
        <label for="youtube_link" class="form-label"><i class="fab fa-youtube"></i> YouTube Link</label>
        <input type="url" class="form-control" name="youtube_link" id="youtube_link" placeholder="https://www.youtube.com/watch?v=XXXX">
      </div>

      <!-- Local Video Input -->
      <div class="mb-3 hidden" id="local_input">
        <label for="local_video" class="form-label"><i class="fas fa-file-video"></i> Local Video</label>
        <input type="file" class="form-control" name="local_video" id="local_video" accept="video/mp4">
      </div>

      <!-- PDF Upload -->
      <div class="mb-3">
        <label for="culinary_pdf" class="form-label"><i class="fas fa-file-pdf"></i> Upload PDF (Optional)</label>
        <input type="file" class="form-control" name="culinary_pdf" id="culinary_pdf" accept="application/pdf">
      </div>

      <!-- Role -->
      <input type="hidden" name="role" value="educational">
      <div class="mb-3">
            <label for="culinary_role" class="form-label">Role</label>
            <select name="role" id="culinary_role">
                <option value="culinary">Culinary</option>
                <option value="educational">Educational</option>
            </select>
      </div>

      <!-- Submit Button -->
      <button type="submit" name="upload" class="btn btn-primary w-100 mt-3">
        <i class="fas fa-cloud-upload-alt"></i> Upload Resource
      </button>

    </form>
  </div>
</div>
<?php } ?>
<script>
  const videoType = document.getElementById('video_type');
  const youtubeInput = document.getElementById('youtube_input');
  const localInput = document.getElementById('local_input');

  videoType.addEventListener('change', function () {
    if (this.value === 'youtube') {
      youtubeInput.classList.remove('hidden');
      localInput.classList.add('hidden');
    } else if (this.value === 'local') {
      youtubeInput.classList.add('hidden');
      localInput.classList.remove('hidden');
    } else {
      youtubeInput.classList.add('hidden');
      localInput.classList.add('hidden');
    }
  });
</script>

</body>
</html>
