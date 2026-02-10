<?php
session_start();
require_once 'config.php';

// Require login
requireLogin();

// Redirect based on role
if (getUserRole() === 'shipper') {
    header('Location: shipper_dashboard.php');
    exit();
} elseif (getUserRole() === 'driver') {
    header('Location: driver_dashboard.php');
    exit();
} else {
    // Invalid role, logout
    session_destroy();
    header('Location: login.php');
    exit();
}
?>
