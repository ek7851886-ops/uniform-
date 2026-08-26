<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    setFlash('danger', 'Please login as admin to access this page.');
    header('Location: ' . SITE_URL . '/admin/login.php');
    exit;
}
