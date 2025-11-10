<?php
$servername = "localhost";
$username = "root"; // Update if your MySQL username is different
$password = ""; // Update if your MySQL has a password
$dbname = "pothan"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
