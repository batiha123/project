<?php
session_start();
include 'connexion.php';
header('Content-Type: application/json');

// Only logged-in users can like or unlike posts.
if(!isset($_SESSION['user_id'])){
    echo json_encode(['status'=>'error']);
    exit;
}

$user_id = $_SESSION['user_id'];
$post_id = (int)$_POST['post_id'];

// Toggle the like: remove it if it already exists, add it if not.
$check = mysqli_query($conn, "SELECT id FROM likes WHERE post_id=$post_id AND user_id=$user_id");
if(mysqli_num_rows($check) > 0){
    mysqli_query($conn, "DELETE FROM likes WHERE post_id=$post_id AND user_id=$user_id");
    $liked = false;
}else{
    mysqli_query($conn, "INSERT INTO likes (post_id, user_id) VALUES ($post_id, $user_id)");
    $liked = true;
}

// Return the updated like count to the browser.
$count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM likes WHERE post_id=$post_id"))['cnt'];

echo json_encode(['status'=>'ok','liked'=>$liked,'count'=>$count]);
?>
