<footer class="mt-auto">
  <div class="container">
    <div class="row">
      <div class="col-md-4 mb-4">
        <h5 class="text-uppercase fw-bold text-white mb-3">Smart<span style="color: var(--secondary-color);">Shop</span></h5>
        <p class="small text-muted">Your ultimate shopping hub for trendsetting gadgetry, contemporary wardrobes, and modern household technologies.</p>
        <div class="d-flex gap-3 mt-3">
          <a href="#" class="text-secondary"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="text-secondary"><i class="fab fa-twitter"></i></a>
          <a href="#" class="text-secondary"><i class="fab fa-instagram"></i></a>
          <a href="#" class="text-secondary"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
      <div class="col-md-2 mb-4">
        <h5 class="text-white text-uppercase small fw-bold mb-3">Shop Sections</h5>
        <ul class="list-unstyled d-flex flex-column gap-2 small">
          <li><a href="index.php">Home</a></li>
          <li><a href="products.php">Products Listing</a></li>
          <li><a href="products.php?category=electronics">Electronics</a></li>
          <li><a href="products.php?category=fashion">Fashion Store</a></li>
        </ul>
      </div>
      <div class="col-md-2 mb-4">
        <h5 class="text-white text-uppercase small fw-bold mb-3">Account</h5>
        <ul class="list-unstyled d-flex flex-column gap-2 small">
          <?php if (isset($_SESSION['auth'])): ?>
            <li><a href="profile.php">My Account</a></li>
            <li><a href="my-orders.php">Order History</a></li>
            <li><a href="logout.php">Logout</a></li>
          <?php else: ?>
            <li><a href="login.php">Customer Login</a></li>
            <li><a href="register.php">Register Account</a></li>
          <?php endif; ?>
          <li><a href="admin/login.php">Admin Panel</a></li>
        </ul>
      </div>
      <div class="col-md-4 mb-4">
        <h5 class="text-white text-uppercase small fw-bold mb-3">Contact Support</h5>
        <p class="small mb-2"><i class="fa fa-envelope me-2" style="color: var(--secondary-color);"></i> support@smartshop.com</p>
        <p class="small mb-2"><i class="fa fa-phone me-2" style="color: var(--secondary-color);"></i> +1 (555) 234-5678</p>
        <p class="small mb-2"><i class="fa fa-map-marker-alt me-2" style="color: var(--secondary-color);"></i> 452 Innovation Way, Tech District, USA</p>
      </div>
    </div>
    
    <hr class="border-secondary opacity-25 my-4">
    
    <div class="row align-items-center">
      <div class="col-md-6 text-center text-md-start">
        <p class="small mb-0 text-muted">&copy; <?php echo date('Y'); ?> SmartShop. Created for semester project. All rights reserved.</p>
      </div>
      <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
        <div class="d-inline-flex gap-2 align-items-center">
          <span class="small text-muted me-2">Secure payments via:</span>
          <span class="badge bg-secondary py-2 px-3 small border border-secondary text-uppercase fw-semibold">Cash On Delivery</span>
          <span class="badge bg-primary py-2 px-3 small border border-primary text-uppercase fw-semibold">Cards / UPI</span>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom Cart JS Actions -->
<script src="assets/js/custom.js"></script>
</body>
</html>
