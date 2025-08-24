<?php
session_start();
include "../dataBase/select.php"; 

// Check if the user is logged in and is an admin 
if (isset($_SESSION['id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
?>
    <!DOCTYPE html>
    <html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
        <title>Cineflix - Admin Dashboard</title>
        <link rel="stylesheet" href="../css/admin_home.css">
        <script>
            function confirmLogout() {
                if (confirm("Are you sure you want to logout?")) {
                    window.location.href = "../logout.php";
                }
            }
        </script>
    </head>

    <body>
        <nav class="navbar">
            <div class="logo">
                <h1 class="cineflix-logo">CINEFLIX</h1>
            </div>
            <ul class="nav-links">
                <li><a href="../Home_page.php">Home</a></li>
                <li><a href="../movies.php">Movies</a></li>
                <li><a href="admin_home.php">Admin Panel</a></li>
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
            <h1 class="page-title">Admin Dashboard</h1>

            <!-- Stats Overview -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Weekly Profits</h3>
                    <?php
                    $queryWeekly = "SELECT SUM(total_price) AS total FROM reservations WHERE YEARWEEK(booked_at) = YEARWEEK(NOW())";
                    $resultWeekly = mysqli_query($dbc, $queryWeekly);
                    $weekly = mysqli_fetch_assoc($resultWeekly);
                    $weeklyTotal = $weekly['total'] ? $weekly['total'] : 0;
                    ?>
                    <p style="font-size: 1.8rem; color: #ffcc00;">$<?= number_format($weeklyTotal, 2) ?></p>
                    <p>This week's revenue</p>
                </div>

                <div class="stat-card">
                    <h3>Monthly Profits</h3>
                    <?php
                    $queryMonthly = "SELECT SUM(total_price) AS total FROM reservations WHERE YEAR(booked_at) = YEAR(NOW()) AND MONTH(booked_at) = MONTH(NOW())";
                    $resultMonthly = mysqli_query($dbc, $queryMonthly);
                    $monthly = mysqli_fetch_assoc($resultMonthly);
                    $monthlyTotal = $monthly['total'] ? $monthly['total'] : 0;
                    ?>
                    <p style="font-size: 1.8rem; color: #ffcc00;">$<?= number_format($monthlyTotal, 2) ?></p>
                    <p>This month's revenue</p>
                </div>

                <div class="stat-card">
                    <h3>Annual Profits</h3>
                    <?php
                    $queryAnnual = "SELECT SUM(total_price) AS total FROM reservations WHERE YEAR(booked_at) = YEAR(NOW())";
                    $resultAnnual = mysqli_query($dbc, $queryAnnual);
                    $annual = mysqli_fetch_assoc($resultAnnual);
                    $annualTotal = $annual['total'] ? $annual['total'] : 0;
                    ?>
                    <p style="font-size: 1.8rem; color: #ffcc00;">$<?= number_format($annualTotal, 2) ?></p>
                    <p>This year's revenue</p>
                </div>
            </div>

            <!-- Weekly Profits Table -->
            <div class="table-container">
                <h2 class="table-title">Weekly Profits</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Year</th>
                            <th>Week</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query1 = "SELECT YEAR(booked_at) AS year, WEEK(booked_at) AS week, SUM(total_price) AS total  
                              FROM reservations  
                              GROUP BY YEAR(booked_at), WEEK(booked_at)
                              ORDER BY year DESC, week DESC";
                        $result1 = mysqli_query($dbc, $query1);

                        if ($result1 && mysqli_num_rows($result1) > 0) {
                            while ($week = mysqli_fetch_assoc($result1)):
                        ?>
                                <tr>
                                    <td><?= htmlspecialchars($week['year']) ?></td>
                                    <td><?= htmlspecialchars($week['week']) ?></td>
                                    <td>$<?= number_format($week['total'], 2) ?></td>
                                </tr>
                        <?php
                            endwhile;
                        } else {
                            echo "<tr><td colspan='3'>No weekly data available</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Monthly Profits Table -->
            <div class="table-container">
                <h2 class="table-title">Monthly Profits</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Year</th>
                            <th>Month</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query2 = "SELECT YEAR(booked_at) AS year, MONTH(booked_at) AS month, SUM(total_price) AS total  
                              FROM reservations  
                              GROUP BY YEAR(booked_at), MONTH(booked_at)
                              ORDER BY year DESC, month DESC";
                        $result2 = mysqli_query($dbc, $query2);

                        if ($result2 && mysqli_num_rows($result2) > 0) {
                            while ($month = mysqli_fetch_assoc($result2)):
                        ?>
                                <tr>
                                    <td><?= htmlspecialchars($month['year']) ?></td>
                                    <td><?= date('F', mktime(0, 0, 0, $month['month'], 1)) ?></td>
                                    <td>$<?= number_format($month['total'], 2) ?></td>
                                </tr>
                        <?php
                            endwhile;
                        } else {
                            echo "<tr><td colspan='3'>No monthly data available</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Annual Profits Table -->
            <div class="table-container">
                <h2 class="table-title">Annual Profits</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Year</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query3 = "SELECT YEAR(booked_at) AS year, SUM(total_price) AS total  
                              FROM reservations  
                              GROUP BY YEAR(booked_at)
                              ORDER BY year DESC";
                        $result3 = mysqli_query($dbc, $query3);

                        if ($result3 && mysqli_num_rows($result3) > 0) {
                            while ($year = mysqli_fetch_assoc($result3)):
                        ?>
                                <tr>
                                    <td><?= htmlspecialchars($year['year']) ?></td>
                                    <td>$<?= number_format($year['total'], 2) ?></td>
                                </tr>
                        <?php
                            endwhile;
                        } else {
                            echo "<tr><td colspan='2'>No annual data available</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Most Booked Movies Table -->
            <div class="table-container">
                <h2 class="table-title">Most Booked Movies</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Movie Title</th>
                            <th>Tickets Purchased</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query4 = "SELECT COUNT(*) AS movie_count, movie_name 
                              FROM reservations 
                              GROUP BY movie_name 
                              ORDER BY movie_count DESC";
                        $result4 = mysqli_query($dbc, $query4);

                        if ($result4 && mysqli_num_rows($result4) > 0) {
                            while ($movie = mysqli_fetch_assoc($result4)):
                        ?>
                                <tr>
                                    <td><?= htmlspecialchars($movie['movie_name']) ?></td>
                                    <td><?= htmlspecialchars($movie['movie_count']) ?></td>
                                </tr>
                        <?php
                            endwhile;
                        } else {
                            echo "<tr><td colspan='2'>No movie data available</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </body>

    </html>
<?php
} else {
    header("Location: ../Home_page.php");
    exit();
}
?>