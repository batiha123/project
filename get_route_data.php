<?php
session_start();
include 'connexion.php';

// Only logged-in users can load saved routes.
if (!isset($_SESSION['user_id'])) {
    die(json_encode(['success' => false, 'message' => 'Not logged in']));
}

// Make sure a route ID was provided.
if (!isset($_GET['id'])) {
    die(json_encode(['success' => false, 'message' => 'No route ID']));
}

$user_id = $_SESSION['user_id'];
$route_id = (int)$_GET['id'];

$query = "SELECT route_data FROM runs WHERE id = $route_id AND user_id = $user_id";
$result = mysqli_query($conn, $query);

// Return the saved route data in JSON form.
if ($row = mysqli_fetch_assoc($result)) {
    echo json_encode([
        'success' => true,
        'route_data' => $row['route_data']
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Route not found'
    ]);
}
?>