<?php
include("dbconnection.php");

if (!isset($_GET['user_id'])) {
    die("User ID not specified.");
}

$user_id = intval($_GET['user_id']);
$successMsg = "";
$errorMsg = "";

// Fetch existing user data
$query = "SELECT firstname, lastname, username, email, phone, profile FROM users WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("User not found.");
}

$user = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $profilePath = $user['profile']; // keep old profile path if no new upload

    // Validate required fields
    if ($firstname == '' || $lastname == '' || $username == '') {
        $errorMsg = "First name, last name, and username are required.";
    } else {
        // Handle profile photo upload
        if (isset($_FILES['profile']) && $_FILES['profile']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['profile']['tmp_name'];
            $fileName = $_FILES['profile']['name'];
            $fileSize = $_FILES['profile']['size'];
            $fileType = $_FILES['profile']['type'];
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));

            $allowedfileExtensions = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($fileExtension, $allowedfileExtensions)) {
                $uploadFileDir = './uploads/';
                if (!is_dir($uploadFileDir)) {
                    mkdir($uploadFileDir, 0755, true);
                }

                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                $dest_path = $uploadFileDir . $newFileName;

                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    $profilePath = $dest_path;
                } else {
                    $errorMsg = "Error moving the uploaded file.";
                }
            } else {
                $errorMsg = "Upload failed. Allowed file types: " . implode(", ", $allowedfileExtensions);
            }
        }

        if ($errorMsg == '') {
            $update_sql = "UPDATE users SET firstname=?, lastname=?, username=?, email=?, phone=?, profile=? WHERE user_id=?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("ssssssi", $firstname, $lastname, $username, $email, $phone, $profilePath, $user_id);

            if ($update_stmt->execute()) {
                $successMsg = "User details updated successfully.";
                $user = [
                    "firstname" => $firstname,
                    "lastname" => $lastname,
                    "username" => $username,
                    "email" => $email,
                    "phone" => $phone,
                    "profile" => $profilePath
                ];
            } else {
                $errorMsg = "Error updating user: " . htmlspecialchars($conn->error);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Update User Details</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 12px;
        }
        .btn-primary {
            font-weight: 600;
        }
        .card-title {
            font-weight: 700;
            font-size: 1.75rem;
        }
        img {
            border-radius: 8px;
            border: 1px solid #ddd;
            max-width: 150px;
            max-height: 150px;
            display: block;
            margin-bottom: 10px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">

      <a href="profile.php" class="btn btn-secondary mb-3"><i class="fa fa-arrow-left"></i> Back</a>

      <div class="card shadow-sm">
        <div class="card-body">

          <h2 class="card-title mb-4">Update User Details</h2>

          <?php if ($successMsg): ?>
            <div class="alert alert-success"><?php echo $successMsg; ?></div>
          <?php endif; ?>

          <?php if ($errorMsg): ?>
            <div class="alert alert-danger"><?php echo $errorMsg; ?></div>
          <?php endif; ?>

          <form method="post" action="" enctype="multipart/form-data">
            <div class="mb-3">
              <label for="firstname" class="form-label">First Name *</label>
              <input type="text" name="firstname" id="firstname" class="form-control" maxlength="50" value="<?php echo htmlspecialchars($user['firstname']); ?>" required />
            </div>

            <div class="mb-3">
              <label for="lastname" class="form-label">Last Name *</label>
              <input type="text" name="lastname" id="lastname" class="form-control" maxlength="50" value="<?php echo htmlspecialchars($user['lastname']); ?>" required />
            </div>

            <div class="mb-3">
              <label for="username" class="form-label">Username *</label>
              <input type="text" name="username" id="username" class="form-control" maxlength="50" value="<?php echo htmlspecialchars($user['username']); ?>" required />
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" name="email" id="email" class="form-control" maxlength="100" value="<?php echo htmlspecialchars($user['email']); ?>" />
            </div>

            <div class="mb-3">
              <label for="phone" class="form-label">Phone</label>
              <input type="text" name="phone" id="phone" class="form-control" maxlength="20" value="<?php echo htmlspecialchars($user['phone']); ?>" />
            </div>

            <div class="mb-3">
              <label for="profile" class="form-label">Profile Photo</label><br>
              <?php if (!empty($user['profile']) && file_exists($user['profile'])): ?>
                <img src="<?php echo htmlspecialchars($user['profile']); ?>" alt="Profile Photo">
              <?php else: ?>
                <p>No profile photo uploaded.</p>
              <?php endif; ?>
              <input type="file" name="profile" id="profile" class="form-control" accept=".jpg,.jpeg,.png,.gif" />
              <small class="form-text text-muted">Leave empty to keep existing photo.</small>
            </div>

            <button type="submit" name="update" class="btn btn-primary w-100">Update User</button>
          </form>

        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>
