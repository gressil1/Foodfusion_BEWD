<?php
include("dbconnection.php");
$cul_id = $_GET["id"];
$cul_qy = "SELECT * FROM culinary WHERE cul_id = $cul_id";
$result_culinary = mysqli_query($conn, $cul_qy);
$record = mysqli_fetch_assoc($result_culinary);
$pdf_down = $record["culinary_pdf"];
$name = $record["culinary_name"]." ".'.pdf';
// Check if the file exists
if (file_exists($pdf_down)) {
    // Get the custom filename from the query parameter, or set a default


    // Set headers to download the file
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $name . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($pdf_down));

    ob_clean();
    flush();

    readfile($pdf_down);
    exit;
} else {
    echo "The requested file does not exist.";
}
?>
