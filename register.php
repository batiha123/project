<?php
session_start();
include 'connexion.php'; // your DB connection

// Keep one message here for sign up / login errors.
$error = ""; // store error messages

// Only run this part when a form is submitted.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Sign up: create a new user account.
    if (isset($_POST['register'])) {
        // Clean the input before using it in SQL.
        $username = mysqli_real_escape_string($conn, trim($_POST['username']));
        $email = mysqli_real_escape_string($conn, trim($_POST['email']));
        $password = trim($_POST['password']);

        // Basic checks before saving the account.
        if (empty($username) || empty($email) || empty($password)) {
            $error = "All fields are required for sign-up.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email format.";
        } else {
            // Stop duplicate accounts with the same email.
            $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
            if (mysqli_num_rows($check) > 0) {
                $error = "Email already registered.";
            } else {
                // Save the password safely, not as plain text.
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                
                
                $insert = mysqli_query($conn, "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed')");
                if ($insert) {
                    // Keep the user logged in after successful sign up.
                    $user_id = mysqli_insert_id($conn);
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['username'] = $username;
                    
                    header("Location: feed.php");
                    exit();
                } else {
                    $error = "Registration failed: " . mysqli_error($conn);
                }
            }
        }
    }

    // Sign in: check an existing account.
    if (isset($_POST['login'])) {
        // Clean the email, but keep the password as-is for verification.
        $email = mysqli_real_escape_string($conn, trim($_POST['email']));
        $password = trim($_POST['password']); // Don't escape for password_verify!

        // Login needs both fields.
        if (empty($email) || empty($password)) {
            $error = "Both fields are required for login.";
        } else {
            // Find the user by email.
            $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
            
             
            
            
            if (mysqli_num_rows($result) == 1) {
                $user = mysqli_fetch_assoc($result);
                
                 
                
                // Make sure the database really has a password saved.
                if (isset($user['password']) && !empty($user['password'])) {
                    // Compare the typed password with the hashed one in the database.
                    if (password_verify($password, $user['password'])) {
                        // Save the session so the user stays logged in.
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        header("Location: feed.php");
                        exit();
                    } else {
                        $error = "Incorrect password.";
                        // Extra debug text for testing only.
                         $error .= " DEBUG: Password verification failed.";
                    }
                } else {
                    $error = "Password field is empty or not found in database.";
                }
            } else {
                $error = "Email not found.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
<title>Runner Community | Login/Register</title>
</head>
<body>

<h1 class="page-title">Where Runners Meet</h1>

<!-- Show any login or sign-up error here -->
<?php if (!empty($error)) : ?>
    <p style="text-align:center; color:red; font-weight:bold; margin-bottom:15px;"><?php echo $error; ?></p>
<?php endif; ?>

<!-- Main box that switches between sign up and sign in -->
<div class="container" id="container">

    <!-- Create account form -->
    <div class="form-container sign-up">
        <form method="post" action="">
            <h1>Create Account</h1>
            <input type="text" name="username" placeholder="Username" required />
            <input type="email" name="email" placeholder="Email" required />
            <input type="password" name="password" placeholder="Password" required />
            <button type="submit" name="register">Sign Up</button>
        </form>
    </div>

    <!-- Login form -->
    <div class="form-container sign-in">
        <form method="post" action="">
            <h1>Sign In</h1>
            <input type="email" name="email" placeholder="Email" required />
            <input type="password" name="password" placeholder="Password" required />
            <button type="submit" name="login">Sign In</button>
        </form>
    </div>

    <!-- Side panel that flips between the two forms -->
    <div class="toggle-container">
        <div class="toggle">
            <div class="toggle-panel toggle-left">
                <h1>Hello, Friend!</h1>
                <p>Create an account to join the running community.</p>
                <button id="login">Sign In</button>
            </div>
            <div class="toggle-panel toggle-right">
                <h1>Welcome Back!</h1>
                <p>Sign in to access the community and your runs.</p>
                <button id="register">Sign Up</button>
            </div>
        </div>
    </div>

</div>

<script>
// Small UI switch for the sliding form effect.
const container = document.getElementById("container");
const registerBtn = document.getElementById("register");
const loginBtn = document.getElementById("login");

registerBtn.addEventListener("click", () => {
    container.classList.add("active");
});

loginBtn.addEventListener("click", () => {
    container.classList.remove("active");
});
</script>
</body>
</html>