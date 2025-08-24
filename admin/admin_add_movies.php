<?php 
include "../dataBase/select.php"; 
include "add_data_movies.php";  
$position = isset($_GET['position']) ? (int)$_GET['position'] : 0; 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Cineflix - Movie Management</title> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <link rel="stylesheet" href="../css/admin_add_movies.css">
</head> 
<body> 
 
<nav class="navbar"> 
    <div class="navbar-title">CINEFLIX - Movie Management</div>
    <a href="admin_home.php" class="back-button"><i class="fas fa-arrow-left"></i> Back to Admin</a>
</nav> 
 
<div class="main-content">
    <!-- Add Movie Form -->
    <div class="form-container">
        <h2 class="section-title">Add New Movie</h2> 
        <form class="movie-form" action="add_data_movies.php" method="POST" enctype="multipart/form-data"> 
            <div class="form-group">
                <label for="title">Title:</label>
                <input type="text" name="title" id="title" required>
            </div>
            
            <div class="form-group">
                <label for="genre">Genre:</label>
                <input type="text" name="genre" id="genre" required>
            </div>
            
            <div class="form-group">
                <label for="release_date">Release Date:</label>
                <input type="date" name="release_date" id="release_date" required>
            </div>
            
            <div class="form-group">
                <label for="display_hour">Display Hour:</label>
                <input type="time" name="display_hour" id="display_hour" required>
            </div>
            
            <div class="form-group">
                <label for="hall">Cinema Hall:</label>
                <input type="text" name="hall" id="hall" required>
            </div>
            
            <div class="form-group">
                <label for="price">Ticket Price ($):</label>
                <input type="number" name="price" id="price" step="0.01" min="0" required>
            </div>
            
            <div class="form-group full-width">
                <label for="description">Description:</label>
                <textarea name="description" id="description" required></textarea>
            </div>
            
            <div class="form-group full-width">
                <label for="poster_image">Poster Image:</label>
                <input type="file" name="poster_image" id="poster_image" accept="image/*" required>
            </div>
            
            <input type="hidden" name="number_of_seats_available" value="100">
            
            <button type="submit" class="submit-btn">Add Movie <i class="fas fa-plus-circle"></i></button>
        </form> 
    </div>

    <!-- Update Trending Section (if position is set) -->
    <?php if ($position > 0): ?> 
    <div class="form-container">
        <h2 class="section-title">Update Trending Movie #<?php echo $position; ?></h2> 
        <form class="movie-form" action="add_trending.php?position=<?php echo $position; ?>" method="POST" enctype="multipart/form-data"> 
            <div class="form-group full-width">
                <label for="trending_image">Select Image:</label>
                <input type="file" name="trending_image" id="trending_image" accept="image/*" required>
            </div>
            <button type="submit" class="submit-btn">Update Trending Movie <i class="fas fa-sync-alt"></i></button>
        </form> 
    </div>
    <?php endif; ?> 

    <!-- Existing Movies -->
    <h2 class="section-title">Existing Movies</h2>
    <div class="movies-grid">
        <?php
        $queryMovies = "SELECT * FROM movies ORDER BY title";
        $resultMovies = mysqli_query($dbc, $queryMovies);
        
        if (mysqli_num_rows($resultMovies) > 0):
            while ($movie = mysqli_fetch_assoc($resultMovies)): 
        ?>
        <div class="movie-card">
            <img src="../<?= htmlspecialchars($movie['poster_image']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>" class="movie-poster">
            <div class="movie-details">
                <h3 class="movie-title"><?= htmlspecialchars($movie['title']) ?></h3>
                <p class="movie-info"><strong>Genre:</strong> <?= htmlspecialchars($movie['genre']) ?></p>
                <p class="movie-info"><strong>Release Date:</strong> <?= htmlspecialchars($movie['release_date']) ?></p>
                <p class="movie-info"><strong>Time:</strong> <?= htmlspecialchars($movie['display_hour']) ?></p>
                <p class="movie-info"><strong>Hall:</strong> <?= htmlspecialchars($movie['hall']) ?></p>
                <p class="movie-info"><strong>Price:</strong> $<?= htmlspecialchars($movie['price']) ?></p>
                
                <form class="delete-form" action="delete_movie.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this movie?');">
                    <input type="hidden" name="movie_image" value="<?= htmlspecialchars($movie['poster_image']) ?>">
                    <input type="hidden" name="movie_id" value="<?= htmlspecialchars($movie['id']) ?>">
                    <button type="submit" class="delete-btn"><i class="fas fa-trash"></i> Delete Movie</button>
                </form>
            </div>
        </div>
        <?php 
            endwhile;
        else:
        ?>
        <div class="form-container">
            <p style="text-align: center; color: #ffcc00; font-size: 1.2rem;">No movies found. Add your first movie above!</p>
        </div>
        <?php endif; ?>
    </div>
</div>

</body> 
</html>
<?php
if (isset($_GET['msg']) && $_GET['msg'] === 'nomovie') {
    echo "<script>alert('No movie matches the uploaded file.');</script>";
}
?>
