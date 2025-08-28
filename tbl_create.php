<?php

    include("dbconnection.php");

    if($conn){
        echo "<script>
        alert('Databse connection success.');</script>";
    }

    // $create = "CREATE TABLE IF NOT EXISTS users(
    // user_id int AUTO_INCREMENT PRIMARY KEY,
    // firstname varchar(50),
    // lastname varchar(50),
    // username varchar(50),
    // email varchar(100),
    // phone varchar(20),
    // profile text,
    // password text)
    // ";

    // $create = "CREATE TABLE IF NOT EXISTS contacts(
    //     id int AUTO_INCREMENT PRIMARY KEY,
    //     fullname VARCHAR(100),
    //     email VARCHAR(100),
    //     messages TEXT
    // )";
    // $create = "CREATE TABLE IF NOT EXISTS recipe(
    //     recipe_id int AUTO_INCREMENT PRIMARY KEY,
    //     recipe_name varchar(50),
    //     recipe_img text,
    //     type varchar(50),
    //     duration varchar(50),
    //     post_date DATE,
    //     country varchar(50),
    //     ingredient text,
    //     cooking_method text,
    //     user_id int,
    //     Foreign Key (user_id) references users(user_id)
    // )";
    // $create = "CREATE TABLE IF NOT EXISTS recipe_share (
    //         share_id INT PRIMARY KEY AUTO_INCREMENT,
    //         recipe_id INT NOT NULL,
    //         shared_by INT NOT NULL,
    //         shared_at varchar(50),
    //         share_context text
    //         );";


    // $create = "CREATE TABLE IF NOT EXISTS cookbooks (
    //             id INT AUTO_INCREMENT PRIMARY KEY,
    //             title VARCHAR(255),
    //             type VARCHAR(100),
    //             cuisine VARCHAR(100),
    //             difficulty VARCHAR(50),
    //             cooking_time VARCHAR(50),
    //             description TEXT,
    //             ingredients TEXT,
    //             methods TEXT,
    //             created_at VARCHAR(50),
    //             book_img TEXT,
    //             user_id INT,
    //             FOREIGN KEY (user_id) REFERENCES users(user_id)
    //         );";

    // $create = "CREATE TABLE IF NOT EXISTS cookbook_comments (
    //             id INT AUTO_INCREMENT PRIMARY KEY,
    //             cookbook_id INT,
    //             user_id INT,
    //             comment TEXT,
    //             rating INT,
    //             created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    //             FOREIGN KEY (cookbook_id) REFERENCES cookbooks(id),
    //             FOREIGN KEY (user_id) REFERENCES users(user_id)
    //         );";

    $create = "CREATE TABLE IF NOT EXISTS culinary(
        cul_id INT AUTO_INCREMENT PRIMARY KEY,
        culinary_name VARCHAR(255),
        video_link TEXT,
        culinary_img TEXT
    )";

    if(mysqli_query($conn, $create)){
        echo "<script>
        alert('Successfully Created!');
        </script>";
    }
?>