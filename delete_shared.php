<?php
  if(session_status()==PHP_SESSION_NONE){
    session_start();
  }

  include"dbconnection.php";


  $rid = $_GET["id"];
  $delete = "DELETE FROM recipe_share WHERE share_id = $rid";
  if(mysqli_query($conn, $delete)){
    echo "<script>
    alert('You removed a recipe from Favourite!');
    window.location.href='profile.php';</script>";
  }
  else{
    echo "<script>
    alert('Something went wrong!');
    window.location.href='profile.php';</script>";
  }
?>