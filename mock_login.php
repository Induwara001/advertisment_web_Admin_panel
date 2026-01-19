<?php
session_start();

// Manually set the session to look like a logged-in Admin
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'AdminUser';
$_SESSION['role'] = 'admin'; // This is the key!

echo "✅ You are now logged in as Admin!<br>";
echo "<a href='admin_users.php'>Click here to go to Admin Dashboard</a>";
?>