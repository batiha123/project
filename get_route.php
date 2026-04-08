<?php
session_start();
include 'connexion.php';

// Stop if no route ID was passed in.
if (!isset($_GET['id'])) {
    die(json_encode(['error' => 'No route ID']));
}

$route_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Load the route that belongs to the current user.
$query = "SELECT * FROM routes WHERE id = $route_id AND user_id = $user_id";
$result = mysqli_query($conn, $query);
$route = mysqli_fetch_assoc($result);

// Return the row if it exists, otherwise send an error.
if ($route) {
    echo json_encode($route);
} else {
    echo json_encode(['error' => 'Route not found']);
}