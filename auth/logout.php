<?php
// Logout Handler
// This file handles user logout by destroying the session

session_start();

// Destroy the session to log out the user
session_destroy();

// Redirect to login/index page
header("Location: ../index.php");
exit;
?>
