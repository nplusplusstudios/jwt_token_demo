<?php
// Clear the cookie
setcookie('auth_token', '', time() - 3600, '/');

// Redirect to login page
header('Location: index.html?message=logged_out');
exit;
?>