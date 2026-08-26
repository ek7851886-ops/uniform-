<?php
// ==========================================
// Anisha Uniform Center - Core Configuration
// ==========================================

// ---- Database settings (default XAMPP values) ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'anisha_uniform_center');
define('DB_USER', 'root');
define('DB_PASS', ''); // default XAMPP MySQL password is empty

// ---- Site settings ----
define('SITE_NAME', 'Anisha Uniform Center');
define('SITE_URL', 'http://localhost/anisha-uniform-center'); // change if your folder name differs
define('CURRENCY', 'Rs. ');

// ---- AI Design Agent (Anthropic Claude API) ----
// Get an API key from https://console.anthropic.com/ and paste it below.
// NEVER commit this key to a public GitHub repo.
define('ANTHROPIC_API_KEY', 'YOUR_ANTHROPIC_API_KEY_HERE');
define('ANTHROPIC_MODEL', 'claude-sonnet-4-5-20250929');

// ---- Session ----
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---- Database connection (PDO) ----
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed. Make sure XAMPP MySQL is running and the database is imported. Error: " . $e->getMessage());
}
