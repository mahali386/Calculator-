<?php
require_once '../includes/session.php';

destroyUserSession();
header('Location: login.php');
exit();
?>
