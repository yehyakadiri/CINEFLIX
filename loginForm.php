<html>
    <head>
<link rel="stylesheet" href="css/home.css">

    </head>
    <body>

    
<!-- Login Form -->
  <div class="login-popup" id="loginForm">
    <div class="login-container">
      <button id="form-close" onclick="hideLoginForm();" class="close-login">&times;</button>
      <h2>Login to Your Account</h2>
      <form action="login.php" method="POST">
        <?php if (isset($_GET['error'])) { ?>
          <p class="error"><?php echo $_GET['error']; ?></p>
        <?php } ?>
        <div class="input-group">
          <label for="email">Email or Username:</label>
          <input type="text" name="uname" id="email"
            value="<?php echo isset($_COOKIE['username']) ? $_COOKIE['username'] : ''; ?>"
            placeholder="Enter your email or username" class="form-input">
        </div>

        <div class="input-group">
          <label for="password">Password:</label>
          <input type="password" name="password" id="password"
            value="<?php echo isset($_COOKIE['password']) ? $_COOKIE['password'] : ''; ?>"
            placeholder="Enter your password" class="form-input">
        </div>

        <div class="remember-me">
          <input type="checkbox" name="remember" id="remember" class="remember-checkbox"
            <?php echo isset($_COOKIE['username']) ? 'checked' : ''; ?>>
          <label for="remember" class="remember-label">Remember me</label>
        </div>

        <input type="submit" value="Login" class="btn">

        <div class="login-links">
          <p class="signup-link">
            Don't have an account? <a href="#" onclick="hideLoginForm(); showSignupForm();">Sign up</a>
          </p>
        </div>
      </form>
    </div>
  </div>
  </body>
</html>