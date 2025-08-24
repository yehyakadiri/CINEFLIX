<?php 
session_start(); 
include "dataBase/select.php"; 
 
if (isset($_POST['uname']) && isset($_POST['password'])) { 
    function validate($data) { 
        $data = trim($data); 
        $data = stripslashes($data); 
        $data = htmlspecialchars($data); 
        return $data; 
    } 
 
    $uname = validate($_POST['uname']); 
    $pass = validate($_POST['password']); 
    $remember = isset($_POST['remember']); // Check if "Remember Me" is checked 
 
    if (empty($uname)) { 
        header("Location: Home_page.php?error=Username or Email is required"); 
        exit(); 
    } elseif (empty($pass)) { 
        header("Location: Home_page.php?error=Password is required");
        exit(); 
    } else { 
        $sql = sprintf( 
            "SELECT * FROM users WHERE (username='%s' OR email='%s') AND password='%s'", 
            mysqli_real_escape_string($dbc, $uname), 
            mysqli_real_escape_string($dbc, $uname), 
            mysqli_real_escape_string($dbc, $pass) 
        ); 
 
        $result = mysqli_query($dbc, $sql); 
 
        if (mysqli_num_rows($result) === 1) { 
            $row = mysqli_fetch_assoc($result); 
            if (($row['username'] === $uname || $row['email'] === $uname) && $row['password'] === $pass) { 
                // Set session variables 
                $_SESSION['username'] = $row['username']; 
                $_SESSION['id'] = $row['id']; 
                $_SESSION['role'] = $row['role']; 
           
 
                // Handle "Remember Me" 
                if ($remember) { 
                    // Set cookies for 30 days 
                    setcookie("username", $uname, time() + (30 * 24 * 60 * 60), "/"); 
                    setcookie("password", $pass, time() + (30 * 24 * 60 * 60), "/"); 
                } else { 
                    // Clear cookies if not checked 
                    setcookie("username", "", time() - 3600, "/"); 
                    setcookie("password", "", time() - 3600, "/"); 
                } 
 
                // Redirect to movies page 
                if (isset($_SESSION['id']) && $_SESSION['role'] === 'admin') {
                header("Location: admin/admin_home.php"); 
                }else{ 
                    header("Location: movies.php"); 
                }
                exit(); 
            } else { 
                header("Location: Home_page.php?error=Incorrect Username or Password"); 
                exit(); 
            } 
        } else { 
            header("Location: Home_page.php?error=Incorrect Username or Password"); 
            exit(); 
        } 
    } 
} else { 
    header("Location: Home_page.php"); 
    exit(); 
} 
?>