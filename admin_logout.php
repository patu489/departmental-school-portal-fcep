<?php
// admin_logout.php
session_start();
// unset all admin session keys
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);
// destroy the session
session_destroy();
// redirect to admin login
header('Location: /course-registration-portal/admin_login.php');
exit();

?>