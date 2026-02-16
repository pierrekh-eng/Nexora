<?php
/**
 * NEXORA Admin Logout
 */

require_once '../config.php';
require_once '../functions.php';

// Logout the user
logoutAdmin();

// Redirect to login page
redirect('login.php');
?>
