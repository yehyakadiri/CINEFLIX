<?php
session_start();
include "dataBase/select.php";

// Check if the search term is submitted
if (isset($_POST['search']) && !empty($_POST['search'])) {
    $search = $_POST['search'];

    // Sanitize input to prevent SQL injection
    $search = mysqli_real_escape_string($dbc, $search);

    // Query the database
    $query = "SELECT * FROM movies WHERE title = '$search'";
    $result = mysqli_query($dbc, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($movie = mysqli_fetch_assoc($result)) {

            header("Location: movies_details.php?id=" . $movie['id']);
            echo "</a><br>";
        }
    } else {
        echo '<script>alert("No movies found"); window.location.href = "movies.php";</script>';
    }
} else {
    echo "Please enter a search term.";
}
?>
