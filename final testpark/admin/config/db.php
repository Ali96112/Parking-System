<?php 
     $servername = "localhost";
     $username = "root";
     $password = "";
     $db_name = "parkingsystem";  
     $pdo = new PDO("mysql:host=localhost;dbname=$db_name;charset=utf8mb4", $username, $password);
     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     
     ?>
