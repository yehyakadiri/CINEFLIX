<?php
session_start();
include "dataBase/select.php";
include 'filterform.php';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cineflix</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/movies.css">
    <script src="cinema.js"></script>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <h1 class="cineflix-logoo">CINEFLIX</h1>
            
        </div>
        <ul class="nav-links">
            <li><a href="Home_page.php">Home</a></li>
            <li><a href="#info-section">About Us</a></li>
             <?php if (isset($_SESSION['username'])): ?>
            <li><a href="profile.php">Profile</a></li>
             <?php endif; ?>
            <li><a href="movies.php">Movies</a></li>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li><a href="admin/admin_home.php">Admin Panel</a></li>
                <li><a href="admin/admin_add_movies.php">Add Movie</a></li>
            <?php endif; ?>
        </ul>
        <div class="icons">
            <form action="search.php" method="POST">
                <input type="text" name="search" placeholder="Search movies..." required>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
            <i class="fas fa-filter icon" onclick="showFilterForm()"></i>
            <?php if (isset($_SESSION['username'])): ?>
                <i class="fas fa-sign-out-alt icon" title="logout" onclick="confirmLogout();"></i>
            <?php else: ?>
                <i class="fas fa-user-circle icon" title="login" id="login" onclick="showLoginForm();"></i>
            <?php endif; ?>
        </div>
    </nav>
    <?php include 'loginForm.php'; ?>
    <?php include 'signupForm.php'; ?>
    <!-- Filter Form Overlay -->
    <div class="filter-overlay" id="filterOverlay">
        <div class="filter-container">
            <button class="close-filter" onclick="hideFilterForm()">&times;</button>
            <h2>Filter Movies</h2>
            <form action="" method="POST">
                <div class="filter-group">
                    <label for="genre">Genre:</label>
                    <select name="genre" id="genre">
                        <option value="">All Genres</option>
                        <option value="action">Action</option>
                        <option value="comedy">Comedy</option>
                        <option value="drama">Drama</option>
                        <option value="horror">Horror</option>
                        <option value="sci-fi">Sci-Fi</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="maxPrice">Max Price:</label>
                    <input type="number" name="maxPrice" id="maxPrice" placeholder="Enter max price">
                </div>

                <div class="filter-group">
                    <label for="displayHours">Display Time:</label>
                    <select name="displayHours" id="displayHours">
                        <option value="">Any Time</option>
                        <option value="before_4">Before 4 PM</option>
                        <option value="after_4">After 4 PM</option>
                        <option value="before_9">Before 9 PM</option>
                        <option value="after_9">After 9 PM</option>
                    </select>
                </div>

                <button type="submit" class="filter-btn">Apply Filters</button>
            </form>
        </div>
    </div>



    <!-- Hero Section -->
    <div class="cinematic-header">
        <div class="header-content">
            <h1>Discover Endless Entertainment</h1>
            <p>Explore our vast collection of movies across all genres</p>
        </div>
    </div>

    <!-- Trending Movies -->
    <div class="container">
        <section class="trending-section">
            <div class="section-header">
                <h2>Trending Now</h2>
                <div class="header-line"></div>
            </div>
            <div class="trending-buttons">
                <?php
                $isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
                $query1 = "SELECT * FROM trending_movies ORDER BY position ASC";
                $result1 = mysqli_query($dbc, $query1);

                for ($i = 1; $i <= 6; $i++) {
                    $trending = mysqli_fetch_assoc($result1);
                    if ($trending && $trending['image_path']) {
                        echo "<div class='trending-slot'>";
                        echo "<a href='movies_details.php?id=" . htmlspecialchars($trending['id']) . "'>";
                        echo "<img src='" . htmlspecialchars($trending['image_path']) . "' alt='Trending Movie $i'>";
                        echo "<div class='movie-overlay'><span>View Details</span></div>";
                        echo "</a>";
                        if ($isAdmin) {
                            echo "<a href='admin/admin_add_movies.php?position=" . $i . "' class='edit-trending'><i class='fas fa-edit'></i></a>";
                        }
                        echo "</div>";
                    } else {
                        if ($isAdmin) {
                            echo "<a href='admin/admin_add_movies.php?position=" . $i . "' class='trending-placeholder'>Add Trending #$i</a>";
                        } else {
                            echo "<div class='trending-placeholder'>Coming Soon</div>";
                        }
                    }
                }
                ?>
            </div>
        </section>
    </div>

    <!-- Genres Section -->
    <div class="genres-container">
        <?php
        $queryGenres = "SELECT DISTINCT genre FROM movies";
        $resultGenres = mysqli_query($dbc, $queryGenres);

        if ($resultGenres):
            while ($genreRow = mysqli_fetch_assoc($resultGenres)):
                $genre = htmlspecialchars($genreRow['genre']);
                $queryMovies = "SELECT * FROM movies WHERE genre='$genre'";
                $resultMovies = mysqli_query($dbc, $queryMovies);
        ?>
                <div class="genre-section">
                    <div class="section-header">
                        <h2><?= $genre ?></h2>
                        <div class="header-line"></div>
                    </div>
                    <div class="movies-container">
                        <?php while ($movie = mysqli_fetch_assoc($resultMovies)): ?>
                            <div class="mov">
                                <a href="movies_details.php?id=<?= htmlspecialchars($movie['id']) ?>">
                                    <img src="<?= htmlspecialchars($movie['poster_image']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
                                    <div class="movie-overlay">
                                        <h4><?= htmlspecialchars($movie['title']) ?></h4>
                                        <span>View Details</span>
                                    </div>
                                </a>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
        <?php
            endwhile;
        endif;
        ?>
    </div>

</body>

</html>