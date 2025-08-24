<?php 
session_start();  
 
include "../dataBase/select.php";  
 
 
if ($_SERVER['REQUEST_METHOD'] == 'POST') { 
    $title = mysqli_real_escape_string($dbc, $_POST['title']); 
    $description = mysqli_real_escape_string($dbc, $_POST['description']); 
    $release_date = mysqli_real_escape_string($dbc, $_POST['release_date']); 
    $genre = mysqli_real_escape_string($dbc, $_POST['genre']); 
    $display_hour = mysqli_real_escape_string($dbc, $_POST['display_hour']); 
    $hall = mysqli_real_escape_string($dbc, $_POST['hall']); 
    $price = mysqli_real_escape_string($dbc, $_POST['price']); 
    $number_of_seats_available = 100;  // Fixed value 
 
    $errors = []; 
 
    // Check required fields 
    if (empty($title)) $errors[] = 'Title is required.'; 
    if (empty($description)) $errors[] = 'Description is required.'; 
    if (empty($release_date)) $errors[] = 'Release Date is required.'; 
    if (empty($genre)) $errors[] = 'Genre is required.'; 
    if (empty($display_hour)) $errors[] = 'Display Hour is required.'; 
    if (empty($hall)) $errors[] = 'Cinema Hall is required.'; 
    if (empty($price)) $errors[] = 'Ticket Price is required.'; 
    if ($_FILES['poster_image']['error'] != UPLOAD_ERR_OK) $errors[] = 'Poster Image is required.'; 
 
    if (empty($errors)) { 
        if ($_FILES['poster_image']['error'] == UPLOAD_ERR_OK) {  
            // Change upload directory to be relative to the root 
            $upload_dir = '../uploads/';  
            $filename = basename($_FILES['poster_image']['name']); 
            $upload_file = $upload_dir . $filename; 
            // Store relative path in database (without the ../) 
            $db_file_path = 'uploads/' . $filename; 
     
            if (!is_dir($upload_dir)) { 
                mkdir($upload_dir, 0755, true); 
            } 
     
            if (move_uploaded_file($_FILES['poster_image']['tmp_name'], $upload_file)) { 
                $query = "INSERT INTO movies (title, description, release_date, genre, poster_image, display_hour, hall, price, number_of_seats_available)  
                          VALUES ('$title', '$description', '$release_date', '$genre', '$db_file_path', '$display_hour', '$hall', '$price', '$number_of_seats_available')"; 
     
                if (@mysqli_query($dbc, $query)) { 
                    echo "<p>The movie has been added successfully!</p>"; 
                    header('Location: ../movies.php');  
                } else { 
                    echo "<p>Error: " . @mysqli_error($dbc) . "</p>"; 
                } 
            } 
             else { 
                echo "<p>Error uploading image.</p>"; 
            } 
        } 
    } else { 
        foreach ($errors as $error) { 
            echo "<p>$error</p>"; 
        } 
    } 
 
    @mysqli_close($dbc); 
} 
?>