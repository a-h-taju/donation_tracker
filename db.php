<?php
$host = "localhost";
$user = "root";   // XAMPP default
$pass = "";       // XAMPP default
$db   = "donation_tracker";

$con = mysqli_connect($host, $user, $pass, $db);

if(!$con){
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
