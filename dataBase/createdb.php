<?php 
$dbName = "cinema"; 
if($dbc = @mysqli_connect('localhost','root', '')){ 
 echo '<p>Successfully connected to MySQL!</p>'; 
 $query = "CREATE DATABASE $dbName";  
 if(@mysqli_query($dbc,$query)){ 
  echo "<p>The database $dbName has been created!</p>"; 
 } 
 else{ 
  echo '<p>'.$dbName.' because:<br />'.mysqli_error($dbc).'.</p>'; 
 } 
 mysqli_close($dbc);  
} 
else{ 
    print '<p>Could not connect to MySQL server:<br />'.mysqli_connect_error().'.</p>'; 
} 
?>