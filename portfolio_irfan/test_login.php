<?php
require 'koneksi.php';
// Usage: php test_login.php username password
$username = $argv[1] ?? 'admin';
$password = $argv[2] ?? 'admin123';
$pwd_hash = md5($password);

echo "Testing login for $username / $password (md5: $pwd_hash)\n";

$stmt = $conn->prepare('SELECT * FROM admin WHERE username = :u AND password = :p');
$stmt->execute([':u' => $username, ':p' => $pwd_hash]);
$admin = $stmt->fetch();
if ($admin) {
    echo "Found admin: " . ($admin['nama'] ?? $admin['username']) . "\n";
} else {
    echo "No admin match\n";
}

$stmt = $conn->prepare('SELECT * FROM users WHERE username = :u AND password = :p');
$stmt->execute([':u' => $username, ':p' => $pwd_hash]);
$user = $stmt->fetch();
if ($user) {
    echo "Found user: " . ($user['nama'] ?? $user['username']) . "\n";
} else {
    echo "No user match\n";
}
?>