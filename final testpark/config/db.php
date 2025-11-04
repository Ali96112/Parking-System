<?php 
     $servername = "localhost";
     $username = "";
     $password = "";
     $db_name = "parkingsystem";  
     $conn = new mysqli($servername, $username, $password, $db_name, 3306);
     if($conn->connect_error){
         die("Connection failed".$conn->connect_error);
     }
 
     
     ?>
