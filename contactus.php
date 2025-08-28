<?php
    include("dbconnection.php");

    if(isset($_POST["submit"])){
        $name = mysqli_escape_string($conn, $_POST["name"]);
        $email = mysqli_escape_string($conn,$_POST["email"]);
        $msg = mysqli_escape_string($conn,$_POST["message"]);
    
    $insert = "INSERT INTO contacts(fullname,email,messages) VALUES ('$name','$email','$msg')";
        if(mysqli_query($conn, $insert)){
            echo "<script>alert('Your message is sent successfully!');
            window.location.href='contactus.php';</script>";
        }
        else{
            echo "<script>alert('Something went wrong!');
            window.location.href='contactus.php';</script>";
        }
    }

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
    <div class="contact_intro">
        <h2>Get in Touch</h2>
        <p>Planning an event? Fill out the form below and our team will get back to you shortly to help bring your vision to life.</p>
    </div><hr>
    <div class="contact_sec">
        <div class="contact_img">
        <img src="img/contactus.jpg" alt="Event decoration" />
        </div>
        <form class="contact_div" action="" method="POST">
        <div class="contact_txt">
            <div class="contact_input">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" placeholder="Enter your name" required />
            </div>
            <div class="contact_input">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="What's your email" required />
            </div>
        </div>
        <div class="contact_input" style="width: 100%;">
            <label for="message">Your message</label>
            <textarea name="message" id="message" placeholder="What's your event about?" rows="5" required></textarea>
        </div>

        <button type="submit" name="submit">Submit</button>
        </form>
    </div>
    <div class="email_contact">
        <h3>Email Contact :</h3>
        <p>sakyaw1@kmd.edu.mm</p>
        <p>swanswan12@gmail.com</p>
    </div>
<?php include('footer.php') ?>

<!-- Bootstrap 5.0.2 JS Bundle CDN (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/javascript.js"></script>
</body>
</html>