<?php
session_start();
include 'connexion.php';

header('Content-Type: application/json');

// Only logged-in users can post comments.
if(!isset($_SESSION['user_id'])){
    echo json_encode(['status'=>'error','msg'=>'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$post_id = (int)$_POST['post_id'];
$content = trim($_POST['comment_content']);

if(!$content){
    echo json_encode(['status'=>'error','msg'=>'Comment cannot be empty']);
    exit;
}

// Save the comment to the database.
$query = "INSERT INTO comments (post_id, user_id, content) VALUES ($post_id, $user_id, '".mysqli_real_escape_string($conn, $content)."')";
if(mysqli_query($conn, $query)){
    // Send the user info back so the page can show the new comment.
    $user_query = mysqli_query($conn, "SELECT username, profile_pic FROM users WHERE id=$user_id");
    $user_data = mysqli_fetch_assoc($user_query);

    echo json_encode([
        'status'=>'ok',
        'username'=>$user_data['username'],
        'profile_pic'=>$user_data['profile_pic'] ? $user_data['profile_pic'] : 'uploads/default_profile.png',
        'content'=>$content,
        'created_at'=>date('Y-m-d H:i:s')
    ]);
} else {
    echo json_encode(['status'=>'error','msg'=>'Database error']);
}
?>
