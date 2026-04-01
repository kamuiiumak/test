<?php
/**
 * index.php - Main Entry Point & Auth Guard
 */
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header("Location: dashboard.php");
} else {
    header("Location: login.php");
}
exit;
