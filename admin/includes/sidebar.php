<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="admin-sidebar" id="sidebarMenu">
  <a class="brand-title text-decoration-none" href="index.php">
    <i class="fa fa-shopping-bag me-1" style="color: var(--admin-primary);"></i> Smart<span>Shop</span>
  </a>
  
  <div class="admin-nav">
    <a href="index.php" class="admin-nav-item <?= ($current_page == 'index.php') ? 'active' : ''; ?>">
      <i class="fa fa-tachometer-alt"></i> Dashboard
    </a>
    
    <a href="categories.php" class="admin-nav-item <?= ($current_page == 'categories.php' || $current_page == 'categories-add.php' || $current_page == 'categories-edit.php') ? 'active' : ''; ?>">
      <i class="fa fa-folder-open"></i> Manage Categories
    </a>
    
    <a href="products.php" class="admin-nav-item <?= ($current_page == 'products.php' || $current_page == 'products-add.php' || $current_page == 'products-edit.php') ? 'active' : ''; ?>">
      <i class="fa fa-boxes"></i> Manage Products
    </a>
    
    <a href="orders.php" class="admin-nav-item <?= ($current_page == 'orders.php' || $current_page == 'orders-view.php') ? 'active' : ''; ?>">
      <i class="fa fa-shopping-basket"></i> Manage Orders
    </a>
    
    <a href="users.php" class="admin-nav-item <?= ($current_page == 'users.php') ? 'active' : ''; ?>">
      <i class="fa fa-users-cog"></i> Manage Users
    </a>
    
    <a href="logout.php" class="admin-nav-item text-danger border-0 mt-5">
      <i class="fa fa-power-off"></i> Exit Admin
    </a>
  </div>
</div>
