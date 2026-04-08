<?php
session_start();
include 'connexion.php';

// Stop here if the user is not logged in.
if (!isset($_SESSION['user_id'])) {
    header("Location: register.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Load the current user's name for the page header.
$user_query = mysqli_query($conn, "SELECT username FROM users WHERE id = $user_id");
$user_data = mysqli_fetch_assoc($user_query);
$username = $user_data['username'];

// Pull all saved runs for this user.
$runs_query = mysqli_query($conn, "SELECT id, title, distance_km, duration_minutes, created_at FROM runs WHERE user_id = $user_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Runs</title>
    <link rel="stylesheet" href="css/my_runs.css">
</head>
<body>

    <div class="navbar">
        <h1>My Runs</h1>
        <div class="navbar-links">
            <a href="feed.php">Feed</a>
        </div>
    </div>

    <div class="container">
        <div class="header">
            <h2>Hello, <?php echo htmlspecialchars($username); ?>!</h2>
            <p>Here are all your running routes</p>
        </div>

        <!-- Show runs if there are any, otherwise show the empty state. -->
        <?php if (mysqli_num_rows($runs_query) > 0): ?>
            <div class="runs-table">
                <table>
                    <thead>
                        <tr>
                            <th>Route Name</th>
                            <th>Distance (km)</th>
                            <th>Duration (minutes)</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($run = mysqli_fetch_assoc($runs_query)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($run['title']); ?></td>
                                <td><?php echo $run['distance_km']; ?></td>
                                <td><?php echo $run['duration_minutes'] ?? 'N/A'; ?></td>
                                <td><?php echo date('M d, Y', strtotime($run['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-message">
                <h3>No runs yet!</h3>
                <p>Go to the map page and create your first running route</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
