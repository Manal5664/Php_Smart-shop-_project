<?php
// Ensure database connection is loaded first
require_once __DIR__ . '/../../config/dbcon.php';

// Secure Admin Middleware: check session flag
if (!isset($_SESSION['admin_auth']) || $_SESSION['admin_auth'] !== true) {
    redirect('login.php', 'Admin access denied. Please log in first.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SmartShop - Admin Dashboard</title>
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- FontAwesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- Custom Admin Styles -->
  <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body class="admin-body">

<?php include 'sidebar.php'; ?>

<div class="admin-main-content">
  <!-- Top Bar Navbar -->
  <div class="admin-topbar">
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-light d-lg-none" type="button" id="sidebarToggle"><i class="fa fa-bars"></i></button>
      <h5 class="fw-bold text-dark mb-0">Control Panel</h5>
    </div>
    
    <div class="dropdown">
      <button class="btn btn-light dropdown-toggle border-0 shadow-sm px-3" type="button" id="adminDrop" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fa fa-user-shield me-2 text-primary"></i><?= htmlspecialchars($_SESSION['admin_user']['username']); ?>
      </button>
      <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg" aria-labelledby="adminDrop">
        <li><a class="dropdown-item" href="../index.php" target="_blank"><i class="fa fa-globe me-2 text-muted"></i>View Site</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="logout.php"><i class="fa fa-sign-out-alt me-2"></i>Sign Out</a></li>
      </ul>
    </div>
  </div>
