<?php
session_start();
include 'connexion.php';

// Keep guests out of profile pages.
if (!isset($_SESSION['user_id'])) {
    header("Location: register.php");
    exit();
}

$logged_user_id = (int) $_SESSION['user_id'];

// Small people search box at the top of the page.
$search_results = [];
$search_query = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['search'])) {
    $search_query = mysqli_real_escape_string($conn, trim($_POST['search']));
    if (!empty($search_query)) {
        $search_q = mysqli_query($conn, "SELECT id, username FROM users WHERE username LIKE '%$search_query%' LIMIT 10");
        while ($result = mysqli_fetch_assoc($search_q)) {
            $search_results[] = $result;
        }
    }
}

// The profile to show comes from the URL.
if (!isset($_GET['user'])) {
    die("User not found");
}

$profile_id = (int) $_GET['user'];

// Load the selected user's profile info.
$user_q = mysqli_query($conn, "
    SELECT id, username, profile_pic 
    FROM users 
    WHERE id = $profile_id
");

$user = mysqli_fetch_assoc($user_q);

if (!$user) {
    die("User not found");
}

// Use the saved profile photo or a default one.
if (!empty($user['profile_pic'])) {
    $profile_pic = $user['profile_pic'];
} else {
    $profile_pic = "uploads/default_profile.png";
}

// Count posts, runs, and distance for the profile summary.
$stats_q = mysqli_query($conn, "
    SELECT 
        (SELECT COUNT(*) FROM posts WHERE user_id=$profile_id) AS total_posts,
        (SELECT COUNT(*) FROM runs WHERE user_id=$profile_id) AS total_runs,
        (SELECT IFNULL(SUM(distance_km),0) FROM runs WHERE user_id=$profile_id) AS total_distance
");

$stats = mysqli_fetch_assoc($stats_q);

// Load this user's posts newest first.
$posts = mysqli_query($conn, "
    SELECT * FROM posts 
    WHERE user_id = $profile_id 
    ORDER BY created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($user['username']); ?> • Profile</title>
<link rel="stylesheet" href="profile.css?v=2">
</head>
<body>

<a href="feed.php" class="back">← Back to feed</a>

<!-- Search bar -->
<div class="search-container">
    <form method="POST">
        <input type="text" name="search" placeholder="Search for people..." value="<?php echo htmlspecialchars($search_query); ?>">
        <button type="submit">Search</button>
    </form>
</div>

<!-- Search results -->
<?php if (!empty($search_results)): ?>
    <div class="search-results">
        <strong>Results:</strong>
        <?php foreach ($search_results as $result): ?>
            <a href="profile.php?user=<?php echo $result['id']; ?>">
                <?php echo htmlspecialchars($result['username']); ?>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Main profile card -->
<div class="profile-container">

    <div class="profile-header">
        <img src="<?php echo $profile_pic; ?>" class="profile-pic">
        <h2><?php echo htmlspecialchars($user['username']); ?></h2>

        <?php if ($logged_user_id == $profile_id) { ?>
           
        <?php } ?>
    </div>

    <div class="profile-stats">
        <div><strong><?php echo $stats['total_posts']; ?></strong><br>Posts</div>
        <div><strong><?php echo $stats['total_runs']; ?></strong><br>Runs</div>
        <div><strong><?php echo $stats['total_distance']; ?> km</strong><br>Distance</div>
    </div>

    <div class="profile-posts">
        <?php while ($post = mysqli_fetch_assoc($posts)) { ?>
            <div class="post">
                <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>

                <?php if (!empty($post['image'])) { ?>
                    <img src="<?php echo $post['image']; ?>">
                <?php } ?>

                <small><?php echo $post['created_at']; ?></small>
            </div>
        <?php } ?>
    </div>

</div>

</body>
</html>
