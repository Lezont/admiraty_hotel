<?php
require_once __DIR__ . '/../config/config.php';

// Clear admin session
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['temp_admin_id']);

// Redirect to admin login
header('Location: ' . BASE_URL . 'admin/login.php');
exit;
