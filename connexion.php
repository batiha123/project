<?php
// Database connection settings.
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "runner_community";

// Open the connection and stop if it fails.
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>