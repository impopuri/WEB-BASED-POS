<?php
// Quick script to generate password hash
// Run this once to get the hash for manual SQL insertion

$password = 'etivacsilog123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: " . $password . "\n";
echo "Hash: " . $hash . "\n";
echo "\n";
echo "SQL INSERT statement:\n";
echo "INSERT INTO users (username, password, role) VALUES ('Robin', '" . $hash . "', 'admin');\n";
?>

