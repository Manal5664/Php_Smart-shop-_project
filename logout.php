<?php
require_once 'config/dbcon.php';

if (isset($_SESSION['auth'])) {
    unset($_SESSION['auth']);
    unset($_SESSION['auth_user']);
    redirect('index.php', 'You have been logged out successfully.');
} else {
    redirect('index.php');
}
?>
