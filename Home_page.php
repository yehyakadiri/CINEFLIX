<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cineflix</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
  <link rel="stylesheet" href="css/home.css">
  <script src="cinema.js" defer></script> <!-- Added defer attribute -->
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar">
    <div class="logo">
      <h1 class="cineflix-logo">CINEFLIX</h1>
    </div>

    <button class="menu-toggle" id="menuToggle">
      <i class="fas fa-bars"></i>
    </button>

    <ul class="nav-links" id="navLinks">
      <li><a href="Home_page.php">Home</a></li>
      <li><a href="#info-section">About Us</a></li>
      <li><a href="movies.php">Movies</a></li>
      <li><a href="#contact-section">Contact</a></li>
      <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <li><a href="admin/admin_home.php">Admin Panel</a></li>
      <?php endif; ?>
    </ul>
    <div class="icons">
      <?php if (isset($_SESSION['username'])): ?>
        <i class="fas fa-sign-out-alt icon" title="Logout" onclick="confirmLogout();"></i>
      <?php else: ?>
        <i class="fas fa-user-circle icon" title="Login" id="login" onclick="showLoginForm();"></i>
      <?php endif; ?>
    </div>
  </nav>

  <?php include 'loginForm.php'; ?>
  <?php include 'signupForm.php'; ?>
  

  <!-- Hero -->
  <section class="home_top">
    <div class="hero-content">
      <h1>Welcome to Your Cinematic Universe</h1>
      <p>Skip the lines, secure the best seats, and make every movie moment yours with instant online booking.</p>
      <button class="scroll-btn" onclick="scrollToInfo()">Discover More</button>
    </div>
  </section>

  <!-- About -->
  <section id="info-section" class="about-section">
    <h2>About Us</h2>
    <p>At Cineflix, we don't just stream movies — we teleport you into another dimension of entertainment.
      Imagine neon lights, infinite popcorn, and VIP access to the latest blockbusters! 🚀🍿</p>
    <a href="movies.php" class="about-btn">Explore Now</a>
  </section>

  <!-- Contact -->
  <footer id="contact-section" class="contact-section">
    <h2>Contact Us</h2>
    <p><i class="fas fa-envelope"></i> contact.us@cineflix.com</p>
    <p><i class="fas fa-phone"></i> (+961) 71 123 456</p>
    <p><i class="fas fa-map-marker-alt"></i> Lebanon</p>
    <div class="social-icons">
      <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
      <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook"></i></a>
    </div>
    <p class="copy">&copy; <?php echo date("Y"); ?> Cineflix. All Rights Reserved.</p>
  </footer>

</body>

</html>