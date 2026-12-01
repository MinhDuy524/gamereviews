<?php
/**
 * logout.php
 * ----------
 * Clears user session and logs out.
 */
session_start();
$_SESSION = [];
session_destroy();

session_start();
$_SESSION['flash'] = "You have been successfully logged out.";
header('Location: index.php');
exit();
