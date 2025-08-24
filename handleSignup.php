<?php
session_start();
include "dataBase/select.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get form data 
    $username = isset($_POST['username']) && !empty($_POST['username']) ? trim($_POST['username']) : null;
    $email = isset($_POST['email']) && !empty($_POST['email']) ? trim($_POST['email']) : null;
    $password = isset($_POST['password']) && !empty($_POST['password']) ? $_POST['password'] : null;
    $cfpassword = isset($_POST['cfpassword']) && !empty($_POST['cfpassword']) ? $_POST['cfpassword'] : null;
    $age = isset($_POST['age']) && !empty($_POST['age']) ? (int) $_POST['age'] : null;
    $gender = isset($_POST['gender']) && !empty($_POST['gender']) ? $_POST['gender'] : null;
    $phone = isset($_POST['phone']) && !empty($_POST['phone']) ? $_POST['phone'] : null;

    // Validation 
    if (!$username || !$email || !$password || !$cfpassword || !$age || !$gender || !$phone) {
        header("Location: Home_page.php?err=Please fill in all required fields.");
        exit();
    }

    if ($password !== $cfpassword) {
        header("Location: Home_page.php?err=Passwords do not match. Please try again.");
        exit();
    }



    // Check if username or email already exists 
    $query = "SELECT * FROM users WHERE username = '$username' OR email = '$email' LIMIT 1";
    $result = mysqli_query($dbc, $query);

    if (mysqli_num_rows($result) > 0) {
        // User exists 
        $existingUser = mysqli_fetch_assoc($result);
        if ($existingUser['username'] === $username && $existingUser['email'] === $email) {

            header("Location: Home_page.php?err=Username and Email are already taken.");
        } elseif ($existingUser['username'] === $username) {
            header("Location: Home_page.php?err=Username is already taken.");
        } elseif ($existingUser['email'] === $email) {
            header("Location: Home_page.php?err=Email is already taken.");
        }

        exit();
    }



    // Insert new user 
    $query = "INSERT INTO users (username, email, password,confirm_password,age, gender, phone, role)  
              VALUES ('$username', '$email', '$password','$cfpassword', $age, '$gender', '$phone', 'user')";

    if (mysqli_query($dbc, $query)) {
        $_SESSION['username'] = $username;
        $_SESSION['id'] = mysqli_insert_id($dbc); // Get the last inserted user ID 
        $_SESSION['role'] = 'user';

        // Redirect to home page 
        header("Location: Home_page.php");
        exit();
    } else {
        $_SESSION['error'] = "DB Error: Could not register user! " . mysqli_error($dbc);
        header("Location: Home_page.php");

        exit();
    }

    // Close the database connection 
    mysqli_close($dbc);
} else {
    header("Location: Home_page.php");
    exit();
}
