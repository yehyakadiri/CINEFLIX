<?php
include "../dataBase/select.php"; 


if (isset($_POST['movie_id']) && isset($_POST['movie_image'])) {
    $movie_id = (int) $_POST['movie_id']; 
    $poster_image = mysqli_real_escape_string($dbc, $_POST['movie_image']); 
    

    $querymovie = "DELETE FROM movies WHERE id = $movie_id";
    $stmt1 =mysqli_query($dbc, $querymovie);
    $querytrendig= "DELETE FROM trending_movies WHERE image_path = '$poster_image'";
    $stmt2 =mysqli_query($dbc, $querytrendig);
    if (file_exists($poster_image)) {
        unlink($poster_image);
    }
    header("Location: admin_add_movies.php");
} else {
    // Redirect back with an error message
    header("Location: admin_movies.php?message=No+movie+ID+provided");
    exit;
}

// Close the database connection
mysqli_close($dbc);
?>
