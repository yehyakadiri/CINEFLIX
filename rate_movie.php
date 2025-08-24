<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

/*if (!isset($_POST['movie_id']) || !isset($_POST['rating'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit;
}*/

$movie_id = intval($_POST['movie_id']);
$user_id = intval($_SESSION['id']);
$rating = intval($_POST['rating']);

if ($rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Invalid rating value']);
    exit;
}

include "dataBase/select.php";

// Start transaction
mysqli_begin_transaction($dbc);

try {
    // Check if user has already rated this movie
    $check_query = "SELECT id FROM movie_ratings WHERE movie_id = $movie_id AND user_id = $user_id";
    $result = mysqli_query($dbc, $check_query);

    if (mysqli_num_rows($result) > 0) {
        // Update existing rating
        $update_rating = "UPDATE movie_ratings SET rating = $rating WHERE movie_id = $movie_id AND user_id = $user_id";
        mysqli_query($dbc, $update_rating);
    } else {
        // Insert new rating
        $insert_rating = "INSERT INTO movie_ratings (movie_id, user_id, rating) VALUES ($movie_id, $user_id, $rating)";
        mysqli_query($dbc, $insert_rating);
    }

    // Update movie's total ratings and sum
    $update_movie = "UPDATE movies m 
                     SET total_ratings = (SELECT COUNT(*) FROM movie_ratings WHERE movie_id = m.id),
                         rating_sum = (SELECT SUM(rating) FROM movie_ratings WHERE movie_id = m.id)
                     WHERE id = $movie_id";
    mysqli_query($dbc, $update_movie);

    mysqli_commit($dbc);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    mysqli_rollback($dbc);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

mysqli_close($dbc);
?>
