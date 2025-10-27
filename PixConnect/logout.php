<?php
require_once __DIR__ . '/common/config.php';

// Destroy session
session_destroy();

// Redirect to login
redirect('login.php');
?>
