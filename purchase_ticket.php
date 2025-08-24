<?php 
session_start(); 
include "dataBase/select.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    // Check if seats are selected 
    if (!isset($_POST['seats']) || empty($_POST['seats'])) { 
        // Redirect back with error message 
        $error_message = urlencode("Please select at least one seat before purchasing tickets."); 
        header("Location: movies_details.php?id=" . $_POST['movie_id'] . "&error=" . $error_message); 
        exit(); 
    } 
 
    $movie_id = $_POST['movie_id']; 
    $selected_seats = $_POST['seats']; 
    $showing_date = $_POST['showing_date']; 
    $number_of_seats = count($selected_seats); 
 

 
    // Get movie details for price and other information 
    $movie_query = "SELECT title, price, display_hour FROM movies WHERE id = ?"; 
    $stmt = mysqli_prepare($dbc, $movie_query); 
    mysqli_stmt_bind_param($stmt, "i", $movie_id); 
    mysqli_stmt_execute($stmt); 
    $movie_result = mysqli_stmt_get_result($stmt); 
    $movie = mysqli_fetch_assoc($movie_result); 
 
    // Calculate total price 
    $total_price = $number_of_seats * $movie['price']; 
 
    // Convert selected seats array to string for reservation 
    $seats_string = implode(',', $selected_seats); 
 
    // Insert into tickets table with showing_date 
    foreach ($selected_seats as $seat) { 
        $sql = "INSERT INTO tickets (movie_id, seat, user_id, showing_date) VALUES (?, ?, ?, ?)"; 
        $stmt = mysqli_prepare($dbc, $sql); 
        mysqli_stmt_bind_param($stmt, "isis", $movie_id, $seat, $_SESSION['id'], $showing_date); 
        if (!mysqli_stmt_execute($stmt)) { 
            echo "Error: " . mysqli_stmt_error($stmt); 
            exit(); 
        } 
    } 
 
    $reservation_sql = "INSERT INTO reservations ( 
        movie_id,  
        user_id,  
        user_name,  
        number_of_seats,  
        total_price,  
        movie_time,  
        movie_date,  
        movie_name, 
        seats 
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"; 
     
    $stmt = mysqli_prepare($dbc, $reservation_sql); 
    mysqli_stmt_bind_param( 
        $stmt, 
        "iisidssss", 
        $movie_id, 
        $_SESSION['id'], 
        $_SESSION['username'], 
        $number_of_seats, 
        $total_price, 
        $movie['display_hour'], 
        $showing_date, 
        $movie['title'], 
        $seats_string 
    ); 
 
    if (mysqli_stmt_execute($stmt)) { 
        echo "Reservation completed successfully!"; 
        header("Location: movies_details.php?id=" . $movie_id); 
        exit(); 
    } else { 
        echo "Error creating reservation: " . mysqli_stmt_error($stmt); 
    } 
 
    mysqli_stmt_close($stmt); 
    mysqli_close($dbc); 
} 
?>