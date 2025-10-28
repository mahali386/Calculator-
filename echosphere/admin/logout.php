<?php
require_once __DIR__ . '/../includes/session.php';

destroyAdminSession();
header('Location: /admin/login.php');
exit();
?>
