<?php
require_once __DIR__ . '/../config/dbcon.php';

if (isset($_SESSION['admin_auth'])) {
    unset($_SESSION['admin_auth']);
    unset($_SESSION['admin_user']);
    redirect('login.php', 'You have been logged out of the admin panel.');
} else {
    redirect('login.php');
}
?>
