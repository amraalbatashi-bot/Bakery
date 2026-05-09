<?php
$host = "localhost";
$user = "root";
$pwd = "";

//connection string 
$conn= new PDO ("mysql:host=$host;dbname=bakery", $user, $pwd);
echo "connected";
?>