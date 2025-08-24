<?php
session_start();
include "dataBase/select.php";

if (isset($_GET['id'])) {
    $movie_id = $_GET['id'];

    // Get movie details  
    $sql = "SELECT * FROM movies WHERE id = $movie_id";
    $result = mysqli_query($dbc, $sql);
    $movie = mysqli_fetch_assoc($result);

    if ($movie) {
?>
        <!DOCTYPE html>
        <html lang="fr">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?php echo $movie['title']; ?> - Cineflix</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
            <link rel="stylesheet" href="css/movies_details.css">
            <script>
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
                        <li><a href="../admin/admin_home.php">Admin Panel</a></li>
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
                <div class="movie-container">
                    <img class="movie-poster" src="../<?php echo $movie['poster_image']; ?>" alt="<?php echo $movie['title']; ?>">
                    <div class="movie-details">
                        <p><strong>Description:</strong> <?php echo $movie['description']; ?></p>
                        <p><strong>Genre:</strong> <?php echo $movie['genre']; ?></p>
                        <p><strong>Release Date:</strong> <?php echo $movie['release_date']; ?></p>
                        <p><strong>Hall:</strong> <?php echo $movie['hall']; ?></p>
                        <p><strong>Display Hour:</strong> <?php echo $movie['display_hour']; ?></p>
                        <p><strong>Price:</strong> $<?php echo $movie['price']; ?></p>

                        <!-- Rating Section -->
                        <div class="rating-section">
                            <div class="current-rating">
                                <h3>Movie Rating</h3>
                                <?php
                                $total_ratings = isset($movie['total_ratings']) ? $movie['total_ratings'] : 0;
                                $rating_sum = isset($movie['rating_sum']) ? $movie['rating_sum'] : 0;

                                $average_rating = $total_ratings > 0
                                    ? round(($rating_sum / $total_ratings) * 20, 1) : 100;
                                ?>
                                <div class="rating-display">
                                    <span class="rating-number"><?php echo $average_rating; ?>%</span>
                                    <span class="total-votes">(<?php echo $total_ratings; ?> votes)</span>
                                </div>
                            </div>

                            <?php if (isset($_SESSION['id'])): ?>
                                <div class="star-rating">
                                    <h3>Rate This Movie</h3>
                                    <div class="stars">
                                        <input type="radio" id="star5" name="rating" value="5" class="star-input">
                                        <label for="star5" class="star-label" title="5 stars">★</label>

                                        <input type="radio" id="star4" name="rating" value="4" class="star-input">
                                        <label for="star4" class="star-label" title="4 stars">★</label>

                                        <input type="radio" id="star3" name="rating" value="3" class="star-input">
                                        <label for="star3" class="star-label" title="3 stars">★</label>

                                        <input type="radio" id="star2" name="rating" value="2" class="star-input">
                                        <label for="star2" class="star-label" title="2 stars">★</label>

                                        <input type="radio" id="star1" name="rating" value="1" class="star-input">
                                        <label for="star1" class="star-label" title="1 star">★</label>
                                    </div>
                                    <div id="rating-message"></div>
                                </div>
                            <?php else: ?>
                                <p class="login-to-rate">Please <a href="movies.php">login</a> to rate this movie</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="seat-section">
                    <h2>Select Your Date and Seats</h2>

                    <div id="error-message"></div>

                    <form action="purchase_ticket.php" method="post" id="seatForm" onsubmit="return validateForm(event,<?= $movie['price'] ?>)">
                        <input type="hidden" name="movie_id" value="<?php echo $movie_id; ?>">

                        <!-- Date selector -->
                        <div class="date-selector">
                            <label for="showing_date">Select Date:</label>
                            <input type="date" id="showing_date" name="showing_date" required min="<?php echo date('Y-m-d'); ?>" onchange="loadAvailableSeats()">
                        </div>

                        <div id="seating-area">
                            <p>Please select a date to view available seats.</p>
                        </div>

                        <button type="submit" class="purchase-btn">Purchase Tickets</button>
                    </form>
                </div>
            </div>

            <script>
                function validateForm(event, amount) {
                    <?php if (!isset($_SESSION['id'])): ?>
                        event.preventDefault();
                        const errorDiv = document.getElementById('error-message');
                        errorDiv.textContent = 'Please log in first to purchase tickets.';
                        errorDiv.style.display = 'block';
                        errorDiv.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        return false;
                    <?php endif; ?>

                    const selectedSeats = document.querySelectorAll('.seat.selected');
                    if (selectedSeats.length === 0) {
                        event.preventDefault();
                        const errorDiv = document.getElementById('error-message');
                        errorDiv.textContent = 'Please select at least one seat before purchasing tickets.';
                        errorDiv.style.display = 'block';
                        errorDiv.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        return false;
                    }

                    // Confirmation prompt
                    const confirmation = confirm("Are you sure you want to purchase these tickets?");
                    if (!confirmation) {
                        event.preventDefault();
                        return false;
                    }

                    // Calculate total amount
                    const totalAmount = amount * selectedSeats.length;

                    // Show alert after confirmation
                    alert(totalAmount.toFixed(2) + "$ has been deducted from your account. Please check your email for confirmation.");

                    selectedSeats.forEach(seat => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'seats[]';
                        input.value = seat.dataset.seat;
                        event.target.appendChild(input);
                    });
                    return true;
                }

                // Clear error message when user starts selecting seats  
                document.addEventListener('click', function(event) {
                    if (event.target.classList.contains('seat')) {
                        document.getElementById('error-message').style.display = 'none';
                    }
                });

                function loadAvailableSeats() {
                    const selectedDate = new Date(document.getElementById('showing_date').value);
                    const currentDate = new Date();
                    if (selectedDate >= currentDate) {
                        const movieId = <?php echo $movie_id; ?>;
                        const date = document.getElementById('showing_date').value;
                        fetch(`get_available_seats.php?movie_id=${movieId}&date=${date}`)
                            .then(response => response.text())
                            .then(html => {
                                document.getElementById('seating-area').innerHTML = html;
                            });
                    } else {
                        event.preventDefault();
                        const errorDiv = document.getElementById('error-message');
                        errorDiv.textContent = 'Please select a valid future date.';
                        errorDiv.style.display = 'block';
                        errorDiv.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                }

                function toggleSeatSelection(seatElement) {
                    if (seatElement.classList.contains('available')) {
                        seatElement.classList.remove('available');
                        seatElement.classList.add('selected');
                    } else if (seatElement.classList.contains('selected')) {
                        seatElement.classList.remove('selected');
                        seatElement.classList.add('available');
                    }
                }

                // Rating functionality 
                document.addEventListener('DOMContentLoaded', function() {
                    const starInputs = document.querySelectorAll('.star-input');
                    const ratingMessage = document.getElementById('rating-message');

                    starInputs.forEach(input => {
                        input.addEventListener('change', function() {
                            const rating = this.value;
                            const movieId = <?php echo $movie_id; ?>;

                            fetch('rate_movie.php', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/x-www-form-urlencoded',
                                    },
                                    body: `movie_id=${movieId}&rating=${rating}`
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        ratingMessage.textContent = 'Thank you for your rating!';
                                        ratingMessage.className = 'success';
                                        // Reload the page after a short delay to show updated rating 
                                        setTimeout(() => location.reload(), 1000);
                                    } else {
                                        ratingMessage.textContent = 'Error: ' + data.message;
                                        ratingMessage.className = 'error';
                                    }
                                })
                                .catch(error => {
                                    ratingMessage.textContent = 'Error submitting rating. Please try again.';
                                    ratingMessage.className = 'error';
                                });
                        });
                    });
                });
            </script>
        </body>

        </html>
<?php
    } else {
        header("Location: ../movies.php");
    }
    mysqli_close($dbc);
} else {
    header("Location: ../movies.php");
    exit();
}
?>