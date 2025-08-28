<?php
include("dbconnection.php");

// Sanitize and validate ID
$cul_id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$cul_qy = "SELECT * FROM culinary WHERE cul_id = $cul_id";
$result_culinary = mysqli_query($conn, $cul_qy);

if (!$result_culinary || mysqli_num_rows($result_culinary) === 0) {
    die("Invalid or missing resource.");
}

$record = mysqli_fetch_assoc($result_culinary);
$videoPath = $record["video_link"]; // Relative path (e.g. "uploads/videos/abc.mp4")
$absPath = __DIR__ . '/' . $videoPath; // Full path for file_exists

// Generate a download filename (e.g., "Tutorial Video.mp4")
$ext = pathinfo($videoPath, PATHINFO_EXTENSION);
$downloadName = $record["culinary_name"] . " Video." . $ext;

// Download file if it exists
if (file_exists($absPath)) {
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($downloadName) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($absPath));

    ob_clean();
    flush();
    readfile($videoPath); // use relative path
    exit;
} else {
    echo "The requested video file does not exist.";
}
?>
