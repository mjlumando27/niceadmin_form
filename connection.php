<?php
$host = "localhost";      // usually localhost
$username = "root";       // your MySQL username
$password = "";           // your MySQL password ("" if none in XAMPP)
$database = "student_registration";  // your database name

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
