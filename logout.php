<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out page</title>
</head>
<body>
    <?php
    session_start();
        session_destroy();
        unset($_SESSION["u_id"]);
        unset($_SESSION["role"]);
        echo"<script>
        alert('Logged out successful!');
        window.location.href='home.php';</script>";
    ?>
</body>
</html>