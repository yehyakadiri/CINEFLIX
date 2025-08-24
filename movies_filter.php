<?php
ob_start();
session_start();

include "dataBase/select.php";
include 'filterform.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Capture form data 
    $selectedGenres = isset($_POST['genre']) ? $_POST['genre'] : [];
    $maxPrice = isset($_POST['maxPrice']) ? $_POST['maxPrice'] : null;
    $displayHours = isset($_POST['displayHours']) ? $_POST['displayHours'] : null;

    // Store the filtered values in the session 
    $_SESSION['filter'] = [
        'genres' => $selectedGenres,
        'maxPrice' => $maxPrice,
        'displayHours' => $displayHours,
    ];

    // Redirect to the same page using GET to prevent form resubmission 
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Retrieve filters from the session 
$filters = isset($_SESSION['filter']) ? $_SESSION['filter'] : [];
$selectedGenres = isset($filters['genres']) ? $filters['genres'] : [];
$maxPrice = isset($filters['maxPrice']) ? $filters['maxPrice'] : null;
$displayHours = isset($filters['displayHours']) ? $filters['displayHours'] : null;

// Build the SQL query 
$query = "SELECT * FROM movies WHERE 1=1";

if (!empty($selectedGenres)) {
    $genres = implode("','", $selectedGenres);
    $query .= " AND genre IN ('$genres')";
}

if (!empty($maxPrice)) {
    $query .= " AND price <= $maxPrice";
}

if ($displayHours === 'after_4') {
    $query .= " AND TIME(display_hour) > '16:00:00'";
} elseif ($displayHours === 'before_9') {
    $query .= " AND TIME(display_hour) < '21:00:00'";
} elseif ($displayHours === 'after_9') {
    $query .= " AND TIME(display_hour) >'21:00:00'";
} elseif ($displayHours === 'before_4') {
    $query .= " AND TIME(display_hour) <'16:00:00'";
}

$result = mysqli_query($dbc, $query);

// Display results 
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="movies.css">
    <script src="cinema.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <title>Cineflix - Filtered Movies</title>
    <link rel="stylesheet" href="css/movies_filter.css">
    <script>
        function confirmLogout() {
            if (confirm("Are you sure you want to logout?")) {
                window.location.href = "logout.php";
            }
        }

        function showFilterForm() {
            document.getElementById('filterOverlay').style.display = 'flex';
        }
        
        function hideFilterForm() {
            document.getElementById('filterOverlay').style.display = 'none';
        }
        
        // Close filter when clicking outside
        document.getElementById('filterOverlay').addEventListener('click', function(e) {
            if (e.target === this) {
                hideFilterForm();
            }
        });
        
        // Close filter with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                hideFilterForm();
            }
        });
    </script>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <h1 class="cineflix-logoo">CINEFLIX</h1>
            
        </div>
        <ul class="nav-links">
            <li><a href="Home_page.php">Home</a></li>
            <li><a href="movies.php">Movies</a></li>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li><a href="admin/admin_home.php">Admin Panel</a></li>
            <?php endif; ?>
        </ul>
        <div class="icons">
            <form class="search-form" action="search.php" method="POST">
                <input type="text" name="search" placeholder="Search movies..." required>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
            <i class="fas fa-filter icon" onclick="showFilterForm()" title="Filter Movies"></i>

            <?php if (isset($_SESSION['username'])): ?>
                <i class="fas fa-sign-out-alt icon" title="logout" onclick="confirmLogout();"></i>
            <?php else: ?>
                <i class="fas fa-user-circle icon" title="login" id="login"></i>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <h1 class="page-title">Filtered Movies</h1>
        
        <!-- Active Filters Display -->
        <?php if (!empty($selectedGenres) || !empty($maxPrice) || !empty($displayHours)): ?>
        <div class="active-filters">
            <h3>Active Filters:</h3>
            <div class="filter-tags">
                <?php if (!empty($selectedGenres)): ?>
                    <span class="filter-tag">Genres: <?= implode(', ', $selectedGenres) ?></span>
                <?php endif; ?>
                
                <?php if (!empty($maxPrice)): ?>
                    <span class="filter-tag">Max Price: $<?= $maxPrice ?></span>
                <?php endif; ?>
                
                <?php if (!empty($displayHours)): ?>
                    <span class="filter-tag">
                        <?php 
                        $timeLabels = [
                            'after_4' => 'After 4 PM',
                            'before_9' => 'Before 9 PM', 
                            'after_9' => 'After 9 PM',
                            'before_4' => 'Before 4 PM'
                        ];
                        echo $timeLabels[$displayHours] ?? $displayHours;
                        ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Movies Grid -->
        <div class="movies-container">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($movie = mysqli_fetch_assoc($result)): ?>
                    <div class="movie-card">
                        <a href="admin/movies_details.php?id=<?= htmlspecialchars($movie['id']) ?>">
                            <img src="<?= htmlspecialchars($movie['poster_image']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
                        </a>
                        <div class="movie-info">
                            <h3 class="movie-title"><?= htmlspecialchars($movie['title']) ?></h3>
                            <p class="movie-detail"><strong>Price:</strong> $<?= htmlspecialchars($movie['price']) ?></p>
                            <p class="movie-detail"><strong>Genre:</strong> <?= htmlspecialchars($movie['genre']) ?></p>
                            <p class="movie-detail"><strong>Time:</strong> <?= htmlspecialchars($movie['display_hour']) ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-results">
                    <h3>No Movies Found</h3>
                    <p>No movies match your filter criteria. Try adjusting your filters.</p>
                    <a href="movies.php" class="browse-movies">Browse All Movies</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filter Form Overlay -->
    <div class="filter-overlay" id="filterOverlay">
        <div class="filter-container">
            <button class="close-filter" onclick="hideFilterForm()">&times;</button>
            <h2>Filter Movies</h2>
            <form action="" method="POST">
                <div class="filter-group">
                    <label>Genres:</label>
                    <div class="checkbox-group">
                        <?php
                        $genres = ['action', 'comedy', 'drama', 'horror', 'sci-fi', 'animation'];
                        foreach ($genres as $genre): 
                        ?>
                        <div class="checkbox-item">
                            <input type="checkbox" name="genre[]" value="<?= $genre ?>" id="<?= $genre ?>"
                                <?= in_array($genre, $selectedGenres) ? 'checked' : '' ?>>
                            <label for="<?= $genre ?>"><?= ucfirst($genre) ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="filter-group">
                    <label for="maxPrice">Max Price:</label>
                    <input type="number" name="maxPrice" id="maxPrice" placeholder="Enter max price" 
                           value="<?= $maxPrice ?>" min="0" step="0.01">
                </div>

                <div class="filter-group">
                    <label for="displayHours">Display Time:</label>
                    <select name="displayHours" id="displayHours">
                        <option value="">Any Time</option>
                        <option value="before_4" <?= $displayHours === 'before_4' ? 'selected' : '' ?>>Before 4 PM</option>
                        <option value="after_4" <?= $displayHours === 'after_4' ? 'selected' : '' ?>>After 4 PM</option>
                        <option value="before_9" <?= $displayHours === 'before_9' ? 'selected' : '' ?>>Before 9 PM</option>
                        <option value="after_9" <?= $displayHours === 'after_9' ? 'selected' : '' ?>>After 9 PM</option>
                    </select>
                </div>

                <button type="submit" class="filter-btn">Apply Filters</button>
            </form>
        </div>
    </div>
</body>

</html>
<?php
mysqli_close($dbc);
ob_end_flush();
?>