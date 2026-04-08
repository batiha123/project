<?php
session_start();
include 'connexion.php';

// Keep guests out of profile pages.
if (!isset($_SESSION['user_id'])) {
    header("Location: register.php");
    exit();
}

$logged_user_id = (int) $_SESSION['user_id'];

// The profile to show comes from the URL.
if (!isset($_GET['user'])) {
    die("User not found");
}

$profile_id = (int) $_GET['user'];

// Load the selected user's profile info.
$user_q = mysqli_query($conn, "
    SELECT id, username, email, profile_pic 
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
    $profile_pic = "assets/default_profile.png";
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
<link rel="stylesheet" href="profile.css">
</head>
<body>

<a href="feed.php" class="back">← Back to feed</a>

<div class="profile-container">

  <div class="profile-header">
    <img src="<?php echo $profile_pic; ?>" class="profile-pic">
    <h2><?php echo htmlspecialchars($user['username']); ?></h2>
    <p><?php echo htmlspecialchars($user['email']); ?></p>

    <?php if ($logged_user_id == $profile_id) { ?>
      <a href="edit_profile.php" class="edit-btn">Edit profile</a>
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