<?php
$dbName = "cinema";

include "select.php";
$query1 = "CREATE TABLE IF NOT EXISTS users ( 
    id INT AUTO_INCREMENT PRIMARY KEY, 
    username VARCHAR(50) NOT NULL UNIQUE, 
    email VARCHAR(100) NOT NULL UNIQUE, 
    password VARCHAR(20) NOT NULL, 
    confirm_password VARCHAR(20) NOT NULL,   
    age INT NOT NULL, 
    gender ENUM('Male', 'Female') NOT NULL, 
    phone INT NOT NULL, 
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user', /* ENUM Limits the possible values to 'admin' or 'user' */ 
    date_entered DATETIME NOT NULL) 
    ";

$query2 = "CREATE TABLE IF NOT EXISTS movies (  
    id INT AUTO_INCREMENT PRIMARY KEY,  
    title VARCHAR(255) NOT NULL, 
    description TEXT, 
    release_date DATE, 
    genre VARCHAR(100), 
    poster_image VARCHAR(255), 
    display_hour TIME NOT NULL, 
    hall VARCHAR(50) NOT NULL, 
    price DECIMAL(10, 2) NOT NULL, 
    number_of_seats_available INT NOT NULL, 
    total_ratings INT DEFAULT 0, 
    rating_sum INT DEFAULT 0 
)";

$query3 = "CREATE TABLE IF NOT EXISTS trending_movies (  
    id INT  PRIMARY KEY,  
    position INT NOT NULL UNIQUE CHECK (position BETWEEN 1 AND 6), 
    image_path VARCHAR(255), 
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
)"; 

$query4 = "CREATE TABLE tickets ( 
    id INT AUTO_INCREMENT PRIMARY KEY, 
    movie_id INT NOT NULL, 
    seat VARCHAR(10) NOT NULL, 
    user_id INT NOT NULL, 
    showing_date DATE NOT NULL, 
    booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, 
    UNIQUE(movie_id, seat, showing_date) 
)"; 

$query5 = "CREATE TABLE reservations ( 
    id INT AUTO_INCREMENT PRIMARY KEY, 
    movie_id INT NOT NULL, 
    user_id INT NOT NULL, 
    user_name VARCHAR(100), 
    phone_number VARCHAR(15), 
    number_of_seats INT NOT NULL, 
    total_price DECIMAL(10, 2), 
    booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, 
    movie_time TIME NOT NULL, 
    movie_date DATE NOT NULL, 
    movie_name VARCHAR(255), 
    seats TEXT NOT NULL 
)"; 

$query6 = "CREATE TABLE IF NOT EXISTS movie_ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    movie_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (movie_id) REFERENCES movies(id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    UNIQUE KEY unique_rating (movie_id, user_id)
)";

$addAdmin = " INSERT INTO `users` (`id`, `username`, `email`, `password`, `confirm_password`, `age`, `gender`, `phone`, `role`, `date_entered`) VALUES ('1', 'admin', '', 'admin', 'admin', '', 'Male', '', 'admin', '2025-08-23 12:44:32.000000')";

@mysqli_query($dbc, $query1 )
    or die("DB Error: Could not create tables! <br />" . @mysqli_error($dbc));

    @mysqli_query($dbc, $query2 )
    or die("DB Error: Could not create tables! <br />" . @mysqli_error($dbc));

        @mysqli_query($dbc, $query3 )
    or die("DB Error: Could not create tables! <br />" . @mysqli_error($dbc));

        @mysqli_query($dbc, $query4 )
    or die("DB Error: Could not create tables! <br />" . @mysqli_error($dbc));

        @mysqli_query($dbc, $query5 )
    or die("DB Error: Could not create tables! <br />" . @mysqli_error($dbc));

        @mysqli_query($dbc, $query6 )
    or die("DB Error: Could not create tables! <br />" . @mysqli_error($dbc));

@mysqli_query($dbc, $addAdmin)
    or die("DB Error: Could not create the admin! <br />" . @mysqli_error($dbc));

print("<h2> Tables was created successfully! </h2>");
@mysqli_close($dbc);
