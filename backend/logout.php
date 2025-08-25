<?php
session_start();
session_unset(); // Optional: clears session variables
session_destroy(); // Destroys session

// Redirect user back to login page
header("Location: login.php");
exit;
?>
