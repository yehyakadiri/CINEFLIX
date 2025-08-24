<?php 
session_start(); 
include "../dataBase/select.php"; 
 

 
$position = isset($_GET['position']) ? (int)$_GET['position'] : 0; 
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    if (isset($_FILES['trending_image']) && $_FILES['trending_image']['error'] == UPLOAD_ERR_OK) { 
        // Upload directory 
        $upload_dir = 'uploads/'; 
        
        if (!is_dir("../" . $upload_dir)) { 
            mkdir("../" . $upload_dir, 0755, true); 
        } 
        

        // Handle the file name
        $original_name = basename($_FILES['trending_image']['name']);
        $upload_file = "../" . $upload_dir . $original_name; 
        $db_file_path = $upload_dir . $original_name;  // Relative path to store in the database

        // Check if the file already exists
        if (file_exists($upload_file)) {
            // echo "The file already exists: $db_file_path<br>";
        } else {
            // Move the uploaded file only if it doesn't already exist
            if (!move_uploaded_file($_FILES['trending_image']['tmp_name'], $upload_file)) {
                echo "Error: Unable to move the uploaded file.";
                exit();
            }
        }

        // Check if the file corresponds to a movie in the movies table 
        $movieQuery = "SELECT * FROM movies WHERE poster_image = '$db_file_path'"; 
        $movieResult = mysqli_query($dbc, $movieQuery); 

        if ($movie = mysqli_fetch_assoc($movieResult)) {
            // If the file matches a movie, insert or update the trending_movies table
            $query = "INSERT INTO trending_movies (position, image_path, id)  
                      VALUES ($position, '$db_file_path', {$movie['id']}) 
                      ON DUPLICATE KEY UPDATE image_path = '$db_file_path', id = {$movie['id']}"; 

            if (mysqli_query($dbc, $query)) { 
                header('Location: ../movies.php'); 
                exit(); 
            } else {
                echo "SQL Error: " . mysqli_error($dbc);
            }
        } else {
             header("Location: admin_add_movies.php?position=$position&msg=nomovie");
exit();

            
        }
    } else {
        echo "Error: No file uploaded or an error occurred during the upload.";
    }
} 
?>