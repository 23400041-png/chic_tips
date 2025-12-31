<?php
// Database connection settings
$host = "localhost";
$user = "root";      // default XAMPP username
$pass = "";          // default XAMPP password (leave empty unless you set one)
$dbname = "nail_salon";  // database name you created in phpMyAdmin

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
