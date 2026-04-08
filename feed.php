<?php
session_start();
include 'connexion.php'; // DB connection

// Stop here if the user is not logged in.
if (!isset($_SESSION['user_id'])) {
    header("Location: register.php");
    exit();
}

$user_id = $_SESSION['user_id'];
// Simple pagination so the page does not load every post at once.
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$posts_per_page = 10;
$offset = ($page - 1) * $posts_per_page;

// Pull the logged-in user's basic info for the sidebar.
$user_query = mysqli_query($conn, "SELECT username, profile_pic FROM users WHERE id = $user_id");
$user_data = mysqli_fetch_assoc($user_query);
$username = $user_data['username'];
$profile_image = $user_data['profile_pic'] ? $user_data['profile_pic'] : 'uploads/default_profile.png';

// Save a new post when the form is submitted.
$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['new_post'])) {
    $content = mysqli_real_escape_string($conn, trim($_POST['content']));
    $image_path = NULL;

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $target_file;
        }
    }

    if (!empty($content) || $image_path) {
        $query = "INSERT INTO posts (user_id, content, image) VALUES ($user_id, '$content', ".($image_path ? "'$image_path'" : "NULL").")";
        mysqli_query($conn, $query);
        header("Location: feed.php");
        exit();
    } else {
        $error = "Post cannot be empty.";
    }
}

// Delete the post, its likes, its comments, and its image file.
if (isset($_GET['delete_post'])) {
    $post_id = (int)$_GET['delete_post'];
  $post_res = mysqli_query($conn, "SELECT image FROM posts WHERE id=$post_id AND user_id=$user_id LIMIT 1");
  if ($post_res && mysqli_num_rows($post_res) > 0) {
    $post_data = mysqli_fetch_assoc($post_res);
    $post_image = $post_data['image'];

    mysqli_query($conn, "DELETE FROM likes WHERE post_id=$post_id");
    mysqli_query($conn, "DELETE FROM comments WHERE post_id=$post_id");
    mysqli_query($conn, "DELETE FROM posts WHERE id=$post_id AND user_id=$user_id");

    if (!empty($post_image) && file_exists($post_image)) {
      unlink($post_image);
    }
  }
    header("Location: feed.php?page=$page");
    exit();
}

// Likes and comments are handled in separate AJAX files.


// Get the total number of posts so pagination can work.
$total_posts_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM posts");
$total_posts = (int)mysqli_fetch_assoc($total_posts_result)['total'];
$total_pages = max(1, (int)ceil($total_posts / $posts_per_page));

// Load only the posts for the current page.
$posts = mysqli_query($conn, "
    SELECT posts.*, users.username, users.profile_pic 
    FROM posts 
    JOIN users ON posts.user_id = users.id 
    ORDER BY posts.created_at DESC
  LIMIT $offset, $posts_per_page
");

// Show simple running stats in the sidebar.
$stats_result = mysqli_query($conn, "
    SELECT COUNT(*) as total_runs, IFNULL(SUM(distance_km),0) as total_distance 
    FROM runs 
    WHERE user_id=$user_id
");
$stats_data = mysqli_fetch_assoc($stats_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Where Runners Meet</title>
<link rel="stylesheet" href="feed.css">
</head>
<body>

<header>Where Runners Meet</header>

<div class="dashboard">
  
  <!-- Left Sidebar -->
  <aside class="sidebar">
    <div class="profile">
      <img src="<?php echo $profile_image; ?>" alt="Profile Picture">
      <h3><?php echo htmlspecialchars($username); ?></h3>
    </div>
    <nav>
      <a href="feed.php">Home</a>
      <a href="profile.php?user=<?php echo $user_id; ?>">My Profile</a>
      <a href="my_runs.php">My Runs</a>
      <a href="#">Settings</a>
      <a href="logout.php">Logout</a>
    </nav>
    <div class="stats">
      <p>Total Runs: <?php echo $stats_data['total_runs']; ?></p>
      <p>Total Distance: <?php echo $stats_data['total_distance']; ?> km</p>
    </div>
  </aside>

  <!-- Main Feed -->
  <main class="feed">
    <!-- New Post Form -->
    <div class="post new-post">
      <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
      <form method="post" enctype="multipart/form-data">
        <textarea name="content" placeholder="What's on your run?" rows="3" style="width:100%; padding:10px;"></textarea>
        <input type="file" name="image" style="margin:10px 0;">
        <button type="submit" name="new_post">Post</button>
      </form>
    </div>

    <!-- Display Posts -->
    <?php while($post = mysqli_fetch_assoc($posts)) { 
        $author_pic = $post['profile_pic'] ? $post['profile_pic'] : 'uploads/default_profile.png';

        // Get like count and check if current user liked
        $like_res = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM likes WHERE post_id=".$post['id']);
        $like_count = mysqli_fetch_assoc($like_res)['cnt'];

        $user_like_res = mysqli_query($conn, "SELECT id FROM likes WHERE post_id=".$post['id']." AND user_id=$user_id");
        $liked = mysqli_num_rows($user_like_res) > 0;

        // Fetch comments
        $comments_query = mysqli_query($conn, "
            SELECT comments.*, users.username, users.profile_pic 
            FROM comments 
            JOIN users ON comments.user_id = users.id 
            WHERE comments.post_id = ".$post['id']." 
            ORDER BY comments.created_at ASC
        ");
    ?>
      <div class="post">
        <div class="post-header">
          <img src="<?php echo $author_pic; ?>" alt="Profile Picture">
          <a href="profile.php?user=<?php echo $post['user_id']; ?>" class="post-username">
            <?php echo htmlspecialchars($post['username']); ?>
          </a>
          <span><?php echo $post['created_at']; ?></span>
          <?php if($post['user_id'] == $user_id) { ?>
            <a href="feed.php?delete_post=<?php echo $post['id']; ?>&page=<?php echo $page; ?>" onclick="return confirm('Delete this post?')" style="margin-left:10px; color:red;">Delete</a>
          <?php } ?>
        </div>
        <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
        <?php if($post['image']) { ?>
          <img src="<?php echo $post['image']; ?>" alt="Post Image">
        <?php } ?>
        <div class="post-actions">
          <button class="like-btn" data-post="<?php echo $post['id']; ?>">
              <?php echo $liked ? "❤️ Unlike" : "🤍 Like"; ?>
          </button>
          <span class="like-count"><?php echo $like_count; ?></span>
        </div>

        <!-- Comments Section -->
        <div class="comments">
          <div class="comment-list" id="comment-list-<?php echo $post['id']; ?>">
            <?php while($comment = mysqli_fetch_assoc($comments_query)) { 
                $commenter_pic = $comment['profile_pic'] ? $comment['profile_pic'] : 'uploads/default_profile.png';
            ?>
              <div class="comment">
                <img src="<?php echo $commenter_pic; ?>" alt="Profile Picture">
                <strong><?php echo htmlspecialchars($comment['username']); ?></strong>
                <span><?php echo nl2br(htmlspecialchars($comment['content'])); ?></span>
                <small><?php echo $comment['created_at']; ?></small>
              </div>
            <?php } ?>
          </div>

          <!-- Comment Form -->
          <form class="comment-form" data-post="<?php echo $post['id']; ?>">
            <textarea id="comment-<?php echo $post['id']; ?>" name="comment_content" placeholder="Write a comment..." rows="1"></textarea>
            <button type="submit">Comment</button>
          </form>
        </div>
      </div>
    <?php } ?>

    <?php if ($total_pages > 1) { ?>
      <div style="display:flex; justify-content:center; align-items:center; gap:12px; margin:16px 0;">
        <?php if ($page > 1) { ?>
          <a href="feed.php?page=<?php echo $page - 1; ?>">Previous</a>
        <?php } ?>
        <span>Page <?php echo $page; ?> of <?php echo $total_pages; ?></span>
        <?php if ($page < $total_pages) { ?>
          <a href="feed.php?page=<?php echo $page + 1; ?>">Next</a>
        <?php } ?>
      </div>
    <?php } ?>
  </main>

  <!-- Right Sidebar -->
  <aside class="right-aside">
  <div class="sidebar-header">
    <h3>🏃‍♂️ Run Planner</h3>
    <p class="sidebar-subtitle">Plan • Track • Achieve</p>
  </div>
  
  <div class="planner-card">
    <div class="card-icon">🗺️</div>
    <h4>Route Planner</h4>
    <p>Create custom running routes with elevation tracking</p>
    <a href="map.php" class="plan-btn primary">
      <span class="btn-icon">📍</span>
      Open Interactive Map
    </a>
  </div>
  
  
  
 
<?php
// Quick weather card for runners in the sidebar.
$weather_api_key = "ab93f8a7c196455e8c260224262801"; // Get from weatherapi.com
$city = "Tunis"; // Change to your city

// Get real weather data
$weather_url = "http://api.weatherapi.com/v1/current.json?key=$weather_api_key&q=" . urlencode($city) . "&aqi=no";
$weather_data = @file_get_contents($weather_url);

if ($weather_data) {
    $weather = json_decode($weather_data, true);
    if (isset($weather['current'])) {
        $temp = round($weather['current']['temp_c']);
        $feels_like = round($weather['current']['feelslike_c']);
        $condition = $weather['current']['condition']['text'];
        $icon_url = $weather['current']['condition']['icon'];
        $humidity = $weather['current']['humidity'];
        $city_name = $weather['location']['name'];
        
        // Pick a rough best time to run based on temperature.
        if ($temp > 25) $best_time = "Early Morning (5-7 AM)";
        elseif ($temp > 20) $best_time = "Morning (6-8 AM)";
        elseif ($temp > 15) $best_time = "Late Afternoon (4-6 PM)";
        else $best_time = "Midday (11 AM-1 PM)";
        
        // Give a quick running tip based on the weather.
        if (stripos($condition, 'rain') !== false) $tip = "Bring rain gear!";
        elseif (stripos($condition, 'sunny') !== false) $tip = "Perfect running weather!";
        elseif (stripos($condition, 'cloud') !== false) $tip = "Great for running";
        elseif ($temp > 28) $tip = "Stay hydrated!";
        else $tip = "Good conditions for running";
    }
}
?>

<div class="weather-widget">
  <h4>🌤️ Live Weather in <?php echo $city_name ?? $city; ?></h4>
  <div class="weather-info">
    <?php if (isset($temp)): ?>
      <div class="weather-temp" style="display: flex; align-items: center; gap: 10px;">
        <img src="<?php echo $icon_url; ?>" alt="<?php echo $condition; ?>" width="40">
        <?php echo $temp; ?>°C
      </div>
      <div class="weather-desc">
        <?php echo $condition; ?> • Feels like <?php echo $feels_like; ?>°C
      </div>
      <div class="weather-time">
        <strong>Best time:</strong> <?php echo $best_time; ?> • <?php echo $tip; ?>
      </div>
      <div style="font-size: 12px; margin-top: 5px; opacity: 0.8;">
        Humidity: <?php echo $humidity; ?>% • Live from WeatherAPI
      </div>
    <?php else: ?>
      <div class="weather-temp">--°C</div>
      <div class="weather-desc">Weather data loading...</div>
      <div class="weather-time">Best time: --</div>
    <?php endif; ?>
  </div>
</div>
  <div class="quick-tips">
    <h4>💡 Running Tips</h4>
    <ul class="tips-list">
      <li>Hydrate 30min before your run</li>
      <li>Dynamic stretches prevent injuries</li>
      <li>Listen to your body's signals</li>
      <li>Track your progress weekly</li>
    </ul>
  </div>
</aside>

<!-- JavaScript remains the same -->
<script>
// AJAX Comment Submission
document.querySelectorAll('.comment-form').forEach(form => {
    form.addEventListener('submit', function(e){
        e.preventDefault();

        const postId = this.getAttribute('data-post');
        const textarea = this.querySelector('textarea');
        const content = textarea.value.trim();
        if(!content) return;

        fetch('comment_post.php', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: 'post_id=' + postId + '&comment_content=' + encodeURIComponent(content)
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'ok'){
                const div = document.createElement('div');
                div.classList.add('comment');
                div.innerHTML = `
                    <img src="${data.profile_pic}" alt="Profile Picture">
                    <strong>${data.username}</strong>
                    <span>${data.content}</span>
                    <small>${data.created_at}</small>
                `;
                document.getElementById('comment-list-' + postId).appendChild(div);
                textarea.value = '';
            } else {
                alert(data.msg || 'Error posting comment');
            }
        });
    });
});

// Like/Unlike functionality
document.querySelectorAll('.like-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const postId = btn.getAttribute('data-post');
        fetch('like_post.php', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: 'post_id=' + postId
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'ok'){
                btn.textContent = data.liked ? '❤️ Unlike' : '🤍 Like';
                btn.nextElementSibling.textContent = data.count;
            }
        });
    });
});
</script>

</body>
</html>
