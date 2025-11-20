<?php
include 'connection.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $query = "DELETE FROM movies WHERE id = $id";

    mysqli_query($conn, $query);

    header("Location: index.php");
    exit();

} else {
    echo "ID missing!";
}
?>
