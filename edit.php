<?php include('connection.php'); ?>
<?php include('header and footer/header.php'); ?>
<?php
if (isset($_GET['id'])) {

    $id = $_GET['id'];
    $query = "SELECT * FROM movies WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $movie = mysqli_fetch_array($result);
    } 
} 
?>

<div class="hero-section container mt-3">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h2>Welcome to Movie Database Update</h2>
                </div>
                <div class="card-body">
                <form action="" method="POST">
                     <!-- Hidden ID -->
                    <input type="hidden" name="id" value="<?php echo $movie['id']; ?>">

                    <div class="mb-3">
                        <label for="title" class="form-label">Movie Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo $movie['title']; ?>">
                    </div>

                    <div class="mb-3">
                        <label for="genre" class="form-label">Movie Type</label>
                        <input type="text" class="form-control" id="genre" name="genre" value="<?php echo $movie['genre']; ?>">
                    </div>

                    <div class="mb-3">
                        <label for="year" class="form-label">Year (release year)</label>
                        <input type="number" class="form-control" id="year" name="year" value="<?php echo $movie['year']; ?>">
                    </div>

                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating</label>
                        <input type="number" class="form-control" id="rating" name="rating" step="any" value="<?php echo $movie['rating']; ?>">
                    </div>

                    <div class="mb-3">
                        <label for="duration" class="form-label">Movie Duration in min</label>
                        <input type="text" class="form-control" id="duration" name="duration" value="<?php echo $movie['duration']; ?>">
                    </div>

                    <div class="mb-3">
                        <label for="language" class="form-label">Language</label>
                        <input type="text" class="form-control" id="language" name="language" value="<?php echo $movie['language']; ?>">
                    </div>

                    <div class="mb-3">
                        <label for="director" class="form-label">Director Name</label>
                        <input type="text" class="form-control" id="director" name="director" value="<?php echo $movie['director']; ?>">
                    </div>

                    <button type="submit" class="btn btn-primary" name="update">Update</button>
                </form>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Update data (POST) -->
<?php
if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $year = $_POST['year'];
    $rating = $_POST['rating'];
    $duration = $_POST['duration'];
    $language = $_POST['language'];
    $director = $_POST['director'];

    $query = "UPDATE movies SET 
                title='$title',
                genre='$genre',
                year='$year',
                rating='$rating',
                duration='$duration',
                language='$language',
                director='$director'
              WHERE id=$id";

    mysqli_query($conn, $query);

    header("Location: index.php");
    exit();
}
?> 


<?php include('header and footer/footer.php'); ?>
