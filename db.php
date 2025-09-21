<?php
$servername = "localhost";
$username   = "root";   // default XAMPP MySQL user
$password   = "";       // default XAMPP MySQL password is blank
$dbname     = "riara_lostfound";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
