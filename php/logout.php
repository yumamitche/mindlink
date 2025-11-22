<?php
/**
 * Logout Handler
 * Destroys session and redirects to landing page
 */

require_once 'config.php';

// Destroy all session data
session_destroy();

// Redirect to landing page
header("Location: ../index.php");
exit();
?>

