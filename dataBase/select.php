<?php 
if ($dbc = @mysqli_connect('localhost', 'root', '')) { 
    $dbname = "cinema"; 
    mysqli_select_db($dbc, $dbname) 
        or die('<p>Could not select the database ' . 
            $dbname . ' because:<br/>' . mysqli_error($dbc) . '.</p>'); 
 
} else { 
   echo '<p>Could not connect to MySQL server: ' . mysqli_connect_error() . '</p>';
} 
?>