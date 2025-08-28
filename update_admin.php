<?php 
include("dbconnection.php");

if(isset($_POST["update"])){
    $id = $_POST["user_id"];
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $uname = $_POST["username"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];

    // Handle profile image upload
    if (!empty($_FILES["profile"]["name"])) {
        $profile_name = time() . "_" . basename($_FILES["profile"]["name"]);
        $temp_name = $_FILES["profile"]["tmp_name"];
        $target = "upload/" . $profile_name;

        // Move uploaded file to upload folder
        if (move_uploaded_file($temp_name, $target)) {
            $profile_path = $target;
        } else {
            echo "<script>alert('Image upload failed!'); window.history.back();</script>";
            exit();
        }
    } else {
        // No new image uploaded, use the old image
        $result = mysqli_query($conn, "SELECT profile FROM users WHERE user_id = $id");
        $row = mysqli_fetch_assoc($result);
        $profile_path = $row["profile"];
    }

    // Update the user data
    $stmt = $conn->prepare("UPDATE users SET firstname=?,lastname=?, username=?, email=?, phone=?, profile=? WHERE user_id=?");
    $stmt->bind_param("ssssssi", $fname,$lname, $uname, $email, $phone, $profile_path, $id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Admin profile updated successfully.'); window.location.href='admin_panel.php';</script>";
    } else {
        echo "<script>alert('Update failed.'); window.history.back();</script>";
    }
}
?>
