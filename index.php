<?php include('connection.php'); ?>
<?php include('header and footer/header.php'); ?>

<div class="hero-section container mt-3">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h2>Welcome to Movie Database</h2>
                </div>
                <div class="card-body">
                <form action="add.php" method="POST">
                    <div class="mb-3">
                        <label for="title" class="form-label">Movie Title</label>
                        <input type="text" class="form-control" id="title" name="title">
                    </div>

                    <div class="mb-3">
                        <label for="genre" class="form-label">Movie Type</label>
                        <input type="text" class="form-control" id="genre" name="genre">
                    </div>

                    <div class="mb-3">
                        <label for="year" class="form-label">Year (release year)</label>
                        <input type="number" class="form-control" id="year" name="year">
                    </div>

                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating</label>
                        <input type="number" class="form-control" id="rating" name="rating" step="any">
                    </div>

                    <div class="mb-3">
                        <label for="duration" class="form-label">Movie Duration in min</label>
                        <input type="text" class="form-control" id="duration" name="duration">
                    </div>

                    <div class="mb-3">
                        <label for="language" class="form-label">Language</label>
                        <input type="text" class="form-control" id="language" name="language">
                    </div>

                    <div class="mb-3">
                        <label for="director" class="form-label">Director Name</label>
                        <input type="text" class="form-control" id="director" name="director">
                    </div>

                    <button type="submit" class="btn btn-primary" name="submit">Add New</button>
                </form>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="section1 container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h2>Movie List</h2>
                </div>
                <div class="card-body">
                <table class="table">
                <tbody>
                <?php
                    // Fetch movies from the database
                    $query = "SELECT * FROM movies";
                    $result = mysqli_query($conn, $query);
                    if(mysqli_num_rows($result) > 0){
                    ?>    
                <thead>
                    <tr>
                    <th scope="col">Id</th>
                    <th scope="col">Movie Title</th>
                    <th scope="col">Movie Type</th>
                    <th scope="col">Year (release year)</th>
                    <th scope="col">Rating</th>
                    <th scope="col">Movie Duration</th>
                    <th scope="col">Language</th>
                    <th scope="col">Director Name</th>
                    <th>Edit</th>
                    <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                    <?php
                      $sn = 1;
                      while($row = mysqli_fetch_array($result)) {
                    ?>
                    <td><?php echo $sn++; ?></td>
                    <td><?php echo $row['title']; ?></td>
                    <td><?php echo $row['genre']; ?></td>
                    <td><?php echo $row['year']; ?></td>
                    <td><?php echo $row['rating']; ?></td>
                    <td><?php echo $row['duration']; ?></td>
                    <td><?php echo $row['language']; ?></td>
                    <td><?php echo $row['director']; ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>"><button class="btn btn-success">Edit</button></a>
                    </td>
                    <td>
                        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
                    </td>
                    </tr>
                    <?php
                    }
                    ?>
                </tbody>
                <?php
                    } 
                    else {
                    echo "<tr><td colspan='8'>No movies found</td></tr>";
                }
                ?>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>


<?php include('header and footer/footer.php'); ?>


    