<?php
session_start();
include "dataBase/select.php";
?> 

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cineflix - My Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <link rel="stylesheet" href="css/profile.css"> 
    <script>
        function confirmCancelReservation(amount) {
            if (confirm("Are you sure you want to cancel your reservation?")) {
                alert("An amount of " + amount + " has been returned to your account. Please check your email");
                return true;
            }
            return false;
        }
        
        function confirmLogout() {
            if (confirm("Are you sure you want to logout?")) {
                window.location.href = "logout.php";
            }
        }
    </script>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <h1 class="cineflix-logo">CINEFLIX</h1>
        </div>
        <ul class="nav-links">
            <li><a href="Home_page.php">Home</a></li>
            <li><a href="movies.php">Movies</a></li>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li><a href="admin/admin_home.php">Admin Panel</a></li>
            <?php endif; ?>
        </ul>
        <div class="icons">
            <?php if (isset($_SESSION['username'])): ?>
                <i class="fas fa-sign-out-alt icon" title="logout" onclick="confirmLogout();"></i>
            <?php else: ?>
                <i class="fas fa-user-circle icon" title="login" id="login"></i>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <h1 class="page-title">My Tickets</h1>
        
        <div class="tickets-container">
            <?php 
            $id = $_SESSION['id'];
            $query = "SELECT title, genre, description, movie_date, display_hour, hall, total_price, seats, user_id, r.id, poster_image 
                      FROM reservations r, movies m 
                      WHERE r.user_id = $id AND r.movie_id = m.id";
            $result = mysqli_query($dbc, $query);
            
            if (mysqli_num_rows($result) > 0): 
                while($tickets = mysqli_fetch_assoc($result)): 
            ?>
            <div class="ticket-card">
                <img src="<?= htmlspecialchars($tickets['poster_image']) ?>" alt="<?= htmlspecialchars($tickets['title']) ?>">
                <div class="ticket-details">
                    <div>
                        <div class="movie-title"><?= htmlspecialchars($tickets['title']) ?></div>
                        <p><strong>Genre:</strong> <?= htmlspecialchars($tickets['genre']) ?></p>
                        <p><strong>Date:</strong> <?= htmlspecialchars($tickets['movie_date']) ?></p>
                        <p><strong>Time:</strong> <?= htmlspecialchars($tickets['display_hour']) ?></p>
                        <p><strong>Hall:</strong> <?= htmlspecialchars($tickets['hall']) ?></p>
                        <p><strong>Seats:</strong> <?= htmlspecialchars($tickets['seats']) ?></p>
                        <p><strong>Price:</strong> $<?= htmlspecialchars($tickets['total_price']) ?></p>
                    </div>
                    
                    <form class="delete-form" action="delete_ticket.php" method="POST" onsubmit="return confirmCancelReservation(<?= $tickets['total_price'] ?>);">
                        <input type="hidden" name="reservation_id" value="<?= htmlspecialchars($tickets['id']) ?>">
                        <input type="hidden" name="user_id" value="<?= htmlspecialchars($tickets['user_id']) ?>">
                        <button type="submit" class="delete-btn">Cancel Reservation</button>
                    </form>
                </div>
            </div>
            <?php 
                endwhile; 
            else: 
            ?>
            <div class="no-tickets">
                <h3>No Tickets Yet</h3>
                <p>You haven't booked any movie tickets yet.</p>
                <a href="movies.php" class="browse-movies">Browse Movies</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>