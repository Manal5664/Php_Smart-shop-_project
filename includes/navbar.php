<?php
// Cart item counter logic
$cart_count = 0;
if (isset($_SESSION['auth'])) {
    $userId = $_SESSION['auth_user']['id'];
    try {
        $count_stmt = $conn->prepare("SELECT SUM(product_qty) as count FROM cart WHERE user_id = :user_id");
        $count_stmt->execute(['user_id' => $userId]);
        $res = $count_stmt->fetch();
        $cart_count = $res['count'] ?? 0;
    } catch (PDOException $e) {
        // Fallback if table error
        $cart_count = 0;
    }
} else {
    // If not logged in, check dynamic PHP Session Cart
    if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $cart_count += isset($item['qty']) ? intval($item['qty']) : 0;
        }
    }
}
?>
<nav class="navbar navbar-expand-lg navbar-light sticky-top navbar-custom py-3">
  <div class="container">
    <a class="navbar-brand me-4 d-flex align-items-center" href="index.php">
      <i class="fa fa-shopping-bag me-2" style="color: var(--primary-color);"></i>
      <span>Smart<span style="color: var(--secondary-color);">Shop</span></span>
    </a>
    
    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <!-- Search Input -->
      <form class="d-flex mx-lg-auto my-3 my-lg-0 col-12 col-lg-5 px-0" action="products.php" method="GET">
        <div class="input-group w-100">
          <input type="text" class="form-control form-control-custom border-end-0" name="search" placeholder="Search for gadgets, apparel..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
          <button class="btn btn-primary-grad px-4" type="submit"><i class="fa fa-search"></i></button>
        </div>
      </form>
      
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link px-3" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link px-3" href="products.php">Shop Products</a></li>
        
        <!-- Cart Badge Icon -->
        <li class="nav-item position-relative me-lg-3 my-2 my-lg-0">
          <a class="nav-link p-2 d-inline-block position-relative" href="cart.php" title="Cart">
            <i class="fa fa-shopping-cart fs-5 text-dark"></i>
            <?php if ($cart_count > 0): ?>
              <span class="badge-cart"><?= $cart_count; ?></span>
            <?php endif; ?>
          </a>
        </li>
        
        <!-- Auth Profile Dropdown -->
        <?php if (isset($_SESSION['auth'])): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle btn btn-light px-3 py-2 border-0 shadow-sm mt-2 mt-lg-0 d-flex align-items-center gap-2" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fa fa-user-circle fs-5" style="color: var(--primary-color);"></i>
              <span class="fw-semibold text-truncate" style="max-width: 120px;"><?= htmlspecialchars($_SESSION['auth_user']['name']); ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2 p-2" aria-labelledby="navbarDropdown" style="border-radius: 12px; min-width: 200px;">
              <li><a class="dropdown-item rounded py-2" href="profile.php"><i class="fa fa-cog me-2 text-muted"></i>My Profile</a></li>
              <li><a class="dropdown-item rounded py-2" href="my-orders.php"><i class="fa fa-history me-2 text-muted"></i>My Orders</a></li>
              <li><hr class="dropdown-divider my-2"></li>
              <li><a class="dropdown-item rounded py-2 text-danger" href="logout.php"><i class="fa fa-sign-out-alt me-2"></i>Sign Out</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link px-3" href="login.php">Sign In</a></li>
          <li class="nav-item"><a class="btn btn-primary-grad ms-lg-2 px-4 py-2 mt-2 mt-lg-0" href="register.php">Sign Up</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
