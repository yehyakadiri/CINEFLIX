<!-- Signup Form -->
<div class="signup-popup" id="signupForm">
    <div class="signup-container">
        <button class="close-signup" onclick="hideSignupForm();">&times;</button>
        <h2>Create Your Account</h2>
        <form action="handleSignup.php" method="POST">
            <?php if (isset($_SESSION['error'])): ?>
                <p class="error"><?php echo $_SESSION['error']; ?></p>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            <div class="signup-form-group">
                <label for="signup-username">Username:</label>
                <input type="text" id="signup-username" name="username" required>
            </div>

            <div class="signup-form-group">
                <label for="signup-email">Email:</label>
                <input type="email" id="signup-email" name="email" required>
            </div>

            <div class="signup-form-group">
                <label for="signup-password">Password:</label>
                <input type="password" id="signup-password" name="password" required>
            </div>

            <div class="signup-form-group">
                <label for="signup-cfpassword">Confirm Password:</label>
                <input type="password" id="signup-cfpassword" name="cfpassword" required>
            </div>

            <div class="signup-form-group">
                <label for="signup-age">Age:</label>
                <input type="number" id="signup-age" name="age" required>
            </div>

            <div class="signup-form-group">
                <label>Gender:</label>
                <div class="signup-gender-group">
                    <div class="signup-gender-option">
                        <input type="radio" id="signup-male" name="gender" value="Male" required>
                        <label for="signup-male">Male</label>
                    </div>
                    <div class="signup-gender-option">
                        <input type="radio" id="signup-female" name="gender" value="Female" required>
                        <label for="signup-female">Female</label>
                    </div>
                </div>
            </div>

            <div class="signup-form-group">
                <label for="signup-phone">Phone Number:</label>
                <input type="number" id="signup-phone" name="phone" required>
            </div>
            
            <button type="submit" class="signup-btn">Sign Up</button>
            <div class="signup-login-link">
                Already have an account? <a href="#" onclick="hideSignupForm(); showLoginForm();">Login</a>
            </div>
        </form>
    </div>
</div>