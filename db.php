<?php
// Database credentials
$host = "localhost";
$username = "root";
$password = "";
$database = "contact";
$port =3307;

// Create connection
$conn = mysqli_connect($host, $username, $password, $database,$port);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Success message (optional for testing)
// echo "Connected successfully";
?>