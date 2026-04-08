<?php
session_start();

// End the session and clear the login state.
session_destroy();

// Send the user back to the login page.
header("Location: register.php");
exit();
?>
