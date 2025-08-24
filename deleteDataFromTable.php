<?php  
include "dataBase/select.php";
 $query = 'DELETE FROM ..'; 
 
    @mysqli_query($dbc,$query)  
    or die ("DB Error: Could not delete data from table person! <br />".@mysqli_error($dbc)); 
  
 echo '<p> All data are deleted inside table person.</p>'; 
 @mysqli_close( $dbc); 
 
?>