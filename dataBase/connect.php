<?php 
$dbName = "cinema"; 
if($dbc = @mysqli_connect('localhost','root', '')){ 
 echo '<p>Successfully connected to MySQL!</p>'; 
 
} 
else{ 
    print '<p>Could not connect to MySQL server:<br />'.mysqli_connect_error().'.</p>'; 
} 
?>