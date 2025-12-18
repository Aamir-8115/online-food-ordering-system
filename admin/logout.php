<?php
// Start the session
session_start();

// Unset the remember me cookies
setcookie("loggedin", "", time() - 3600, "/");
setcookie("username", "", time() - 3600, "/");

// Destroy the session
session_destroy();

// Redirect to index.php
$url = 'index.php';
header('Location: ' . $url);
?>
