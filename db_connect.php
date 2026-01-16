<?php
$servername = "localhost:3306";   // IMPORTANT: include port
$username = "root";
$password = "";
$database = "dietap";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
