<?php
include('connection.php');

// Step 1: Check if form is submitted
if(isset($_POST['submit'])){

    // Step 2: Use isset() to avoid warnings
    $title = $_POST['title'] ;
    $genre = $_POST['genre'] ;
    $year = $_POST['year'] ;
    $rating = $_POST['rating'] ;
    $duration = $_POST['duration'];
    $language = $_POST['language'] ;
    $director = $_POST['director'];

    // Step 3: Insert into DB
    $query = "INSERT INTO movies (title, genre, year, rating, duration, language, director)
              VALUES ('$title', '$genre', '$year', '$rating', '$duration', '$language', '$director')";

    if(mysqli_query($conn, $query)){
        header("Location: index.php");
    } else {
        echo "Error!";
        header("Location: index.php");
    }
}
?>
