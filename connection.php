<?php
// Database connection settings
$server = "localhost";
$username = "root";       // XAMPP default username
$password = "";           // XAMPP me by default blank hota hai
$database = "movie_app";  // apne database ka naam

// Database connection settings
$conn = mysqli_connect($server, $username, $password, $database);

// Check connection
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

?>