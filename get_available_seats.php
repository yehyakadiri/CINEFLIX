<?php 
include "dataBase/select.php";

if (isset($_GET['movie_id']) && isset($_GET['date'])) { 
    $movie_id = (int)$_GET['movie_id']; 
    $showing_date = $_GET['date']; 
 
    // Get already booked seats for this movie and date 
    $query = "SELECT seat FROM tickets WHERE movie_id = ? AND showing_date = ?"; 
    $stmt = mysqli_prepare($dbc, $query); 
    mysqli_stmt_bind_param($stmt, "is", $movie_id, $showing_date); 
    mysqli_stmt_execute($stmt); 
    $result = mysqli_stmt_get_result($stmt); 
     
    $booked_seats = []; 
    while ($row = mysqli_fetch_assoc($result)) { 
        $booked_seats[] = $row['seat']; 
    } 
 
    // Generate seat map 
    $rows = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H']; 
    foreach ($rows as $row) { 
        echo '<div class="seat-label">' . $row . '</div>'; 
        echo '<div class="seat-container">'; 
        for ($col = 1; $col <= 10; $col++) { 
            $seat = $row . $col; 
             
            if (in_array($seat, $booked_seats)) { 
                echo '<div class="seat taken" title="Seat Taken">' . $col . '</div>'; 
            } else { 
                echo '<div class="seat available" data-seat="' . $seat . '" onclick="toggleSeatSelection(this)">' . $col . '</div>'; 
            } 
        } 
        echo '</div>'; 
    } 
 
    mysqli_close($dbc); 
} 
?>