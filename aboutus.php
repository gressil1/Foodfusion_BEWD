<?php
    include("dbconnection.php");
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
<?php include('header.php') ?>



  <div class="aboutus_intro">
    <div class="about_introtxt">
      <h2>About Our Company</h2>
      <p>Learn more about our passion for creating unforgettable events and our commitment to excellence in every detail.</p>
    </div>
    <img src="img/about_us.jpg" alt="About Us intro photo">
  </div>
  <div class="about_num_list">
    <div class="about_num">
      <h3>20</h3>
      <p>Breakfast Option</p>
    </div>
    <div class="about_num">
      <h3>55+</h3>
      <p>Dinner Option</p>
    </div>
    <div class="about_num">
      <h3>50+</h3>
      <p>Joined Users</p>
    </div>
    <div class="about_num">
      <h3>11</h3>
      <p>Year of Experience</p>
    </div>
  </div>

  <div class="aboutus_taste">
    <img src="img/cake_curry.jpg" alt="about us taste dish">
    <div class="taste_txt">
      <h3>Where Every Dish is a Masterpiece of Taste and Elegance</h3>
      <p>Indulge in a menu thoughtfully crafted with the finest ingredients and prepared by our talented culinary team. From irresistible starters to unforgettable main courses, every bite is a celebration of flavor and refinement.</p>
      <ol>
        <li>Expert Event Hosting Services</li>
        <li>Curated Seasonal Menu Updates</li>
        <li>Nutritious and Healthy Dining Options</li>
      </ol>
    </div>
  </div>
  <div class="chef_list">
    <h3>Meet Our Chef</h3>
    <div class="chef_info">
      <img src="img/chef1.jpg" alt="Image of chef">
      <h4>Jillson Mark</h4>
      <p>Assistant Chef</p>
      <p>5 Years of Experience</p>
    </div>
    <div class="chef_info">
      <img src="img/chef2.jpg" alt="Image of chef">
      <h4>Esther Howard</h4>
      <p>Chef de Cuisine</p>
      <p>11 Years of Experience</p>
    </div>
    <div class="chef_info">
      <img src="img/chef3.jpg" alt="Image of chef">
      <h4>Elisa Brinegarer</h4>
      <p>Chef</p>
      <p>12 Years of Experience</p>
    </div>
    <div class="chef_info">
      <img src="img/chef4.jpg" alt="Image of chef">
      <h4>Michael Gordon</h4>
      <p>Executive Chef</p>
      <p>15 Years of Experience</p>
    </div>
  </div>
  <div class="news_list">
    <h3>Latest Blogs</h3>
    <div class="news">
      <img src="img/news1.jpg" alt="What news image">
      <ul><li>June 8, 2025</li></ul>
      <h4>Seasonal Specials: What's New at Dynasty Restaurant</h4>
    </div>
    <div class="news">
      <img src="img/news2.jpg" alt="What news image">
      <ul><li>June 15, 2025</li></ul>
      <h4>A Taste of Tradition: The Legacy of Dynasty Recipes</h4>
    </div>
    <div class="news">
      <img src="img/news3.jpg" alt="What news image">
      <ul><li>June 21, 2025</li></ul>
      <h4>Pairing Perfection: Beverage and Dish Combos</h4>
    </div>
    <div class="view_all">
      <a href="#">View All Blogs</a>
    </div>
  </div>




<?php include('footer.php') ?>

<!-- Bootstrap 5.0.2 JS Bundle CDN (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/javascript.js"></script>
</body>
</html>