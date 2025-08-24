<?php
include "dataBase/select.php";


    if (isset($_POST['reservation_id']) && isset($_POST['user_id'])) {
        $reservation_id = (int) $_POST['reservation_id']; 
        $user_id=  (int) $_POST['user_id'];   
    
        $queryreservations = "DELETE FROM reservations WHERE id = $reservation_id";
        $stmt1 =mysqli_query($dbc, $queryreservations);
        $queryticket= "DELETE FROM tickets WHERE user_id = '$user_id'";
        $stmt2 =mysqli_query($dbc, $queryticket);
       
        header("Location: profile.php");
    } else {
        // Redirect back with an error message
        header("Location: admin_movies.php?message=No+movie+ID+provided");
        exit;
    }



// Close the database connection
mysqli_close($dbc);
?>
