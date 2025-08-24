<?php  
include "dataBase/select.php";  
 
// Insert admin  
$queryAdmin = "INSERT INTO users (username, email, password, age, gender, phone, role)   
               VALUES ('admin', 'admin@example.com', 'admin', 30, 'Male', 123456789, 'admin')";  
 
// Insert user  
$queryUser = "INSERT INTO users (username, email, password, age, gender, phone, role)   
              VALUES ('user', 'user@example.com', 'user', 20, 'Female', 987654321, 'user')";  
 
// Execute queries  
@mysqli_query($dbc, $queryAdmin)   
    or die ("DB Error: Could not insert admin! <br />" . @mysqli_error($dbc));  
 
@mysqli_query($dbc, $queryUser)   
    or die ("DB Error: Could not insert user! <br />" . @mysqli_error($dbc));  
 
print("<h2> The admin and user were added successfully! </h2>");  
@mysqli_close($dbc);  
?>