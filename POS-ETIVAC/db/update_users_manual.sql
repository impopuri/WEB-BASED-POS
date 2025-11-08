-- Manual SQL to update users
-- Run this in phpMyAdmin if you prefer manual method

USE `etivac_pos`;

-- Delete default users
DELETE FROM users WHERE username IN ('admin', 'cashier');

-- Create new user: Robin
-- Password: etivacsilog123
-- IMPORTANT: Generate the hash first by running: generate_password_hash.php
-- Or use the update_users.php web interface (recommended)

-- Example (replace with actual hash from generate_password_hash.php):
-- INSERT INTO users (username, password, role) VALUES 
-- ('Robin', 'YOUR_HASH_HERE', 'admin');

-- To generate hash, run this PHP code:
-- <?php echo password_hash('etivacsilog123', PASSWORD_DEFAULT); ?>

