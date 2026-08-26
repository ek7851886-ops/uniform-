<?php
// Run this ONCE in browser (e.g. http://localhost/anisha-uniform-center/generate_admin_password.php)
// to get a real password hash, then update the admin row in the database with it.
// Delete this file after use for security.

$password = 'admin123'; // <-- change this to your desired admin password
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h3>Password Hash Generator</h3>";
echo "<p>Password: <strong>" . htmlspecialchars($password) . "</strong></p>";
echo "<p>Hash: <code>" . $hash . "</code></p>";
echo "<p>Run this SQL in phpMyAdmin to set your admin password:</p>";
echo "<pre>UPDATE users SET password = '" . $hash . "' WHERE email = 'admin@anishauniform.com';</pre>";
echo "<p style='color:red'>Delete this file after use.</p>";
