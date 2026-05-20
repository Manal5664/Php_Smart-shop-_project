<?php
$page_title = "Home";
require_once 'includes/header.php';
?>

<!-- Hero Banner Section -->
<section class="hero-section text-center text-lg-start animate-fade-in">
  <div class="container position-relative" style="z-index: 1;">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-5 mb-lg-0">
        <span class="badge bg-primary px-3 py-2 rounded-pill text-uppercase mb-3 small fw-semibold">New Arrivals 2026</span>
        <h1 class="display-3 fw-bold text-dark mb-3" style="line-height: 1.15; letter-spacing: -1.5px;">
          Upgrade Your <span class="text-primary">Smart Life</span> Today
        </h1>
        <p class="lead text-muted mb-4">
          Discover cutting-edge gadgets, premium tailored fashion, and energy-efficient appliances. Enjoy express delivery and secure transaction support.
        </p>
        <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
          <a href="products.php" class="btn btn-primary-grad px-5 py-3 fs-5">Shop Catalog</a>
          <a href="#categories" class="btn btn-outline-custom px-4 py-3 fs-5">View Categories</a>
        </div>
      </div>
      <div class="col-lg-6 text-center">
        <!-- Display our generated physical smartwatch image as hero visual -->
        <div class="position-relative d-inline-block">
          <div class="position-absolute bg-primary rounded-circle blur opacity-10" style="width: 400px; height: 400px; top: -50px; left: -50px; z-index: -1;"></div>
          <img src="assets/images/smartwatch.jpg" alt="Smart Watch Banner" class="img-fluid rounded-4 shadow-2xl border" style="max-height: 450px; object-fit: cover;">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Categories Section -->
<section class="py-5" id="categories">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-dark">Browse Categories</h2>
      <p class="text-muted">Pick your department and explore specialized items</p>
    </div>
    
    <div class="row justify-content-center g-4">
      <?php
      try {
          $categories_stmt = $conn->query("SELECT * FROM categories WHERE status = 1 LIMIT 6");
          $categories = $categories_stmt->fetchAll();
          
          if ($categories) {
              foreach ($categories as $cat) {
                  ?>
                  <div class="col-6 col-md-4 col-lg-3 text-center">
                    <a href="products.php?category=<?= $cat['slug']; ?>" class="category-card d-block">
                      <div class="category-icon-box">
                        <?= getCategoryImage($cat['image'], $cat['name']); ?>
                      </div>
                      <h5 class="fw-bold text-dark mb-0"><?= htmlspecialchars($cat['name']); ?></h5>
                    </a>
                  </div>
                  <?php
              }
          } else {
              echo '<p class="text-muted text-center">No categories found.</p>';
          }
      } catch (PDOException $e) {
          echo '<div class="alert alert-danger">Error fetching categories: ' . $e->getMessage() . '</div>';
      }
      ?>
    </div>
  </div>
</section>

<!-- Trending/Popular Products -->
<section class="py-5 bg-white">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4">
      <div>
        <h2 class="fw-bold text-dark mb-1">Popular Right Now</h2>
        <p class="text-muted mb-0 small">The most loved items by our clients</p>
      </div>
      <a href="products.php" class="text-decoration-none fw-semibold small">View All <i class="fa fa-arrow-right ms-1"></i></a>
    </div>
    
    <div class="row g-4">
      <?php
      try {
          $popular_stmt = $conn->query("SELECT * FROM products WHERE status = 1 AND popular = 1 LIMIT 4");
          $popular_products = $popular_stmt->fetchAll();
          
          if ($popular_products) {
              foreach ($popular_products as $prod) {
                  ?>
                  <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="product-card">
                      <div class="product-img-wrapper">
                        <span class="product-badge">Trending</span>
                        <?php if ($prod['original_price'] > $prod['price']): ?>
                          <?php 
                          $disc = round((($prod['original_price'] - $prod['price']) / $prod['original_price']) * 100);
                          ?>
                          <span class="product-badge-discount">-<?= $disc; ?>%</span>
                        <?php endif; ?>
                        <a href="product-view.php?product=<?= $prod['slug']; ?>">
                          <?= getProductImage($prod['image'], $prod['name']); ?>
                        </a>
                      </div>
                      <div class="product-details">
                        <div>
                          <a href="product-view.php?product=<?= $prod['slug']; ?>" class="product-title"><?= htmlspecialchars($prod['name']); ?></a>
                          <div class="stars-rating small mb-2">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-half-alt"></i>
                            <span class="text-muted small ms-1">(4.5)</span>
                          </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                          <div>
                            <span class="product-price">$<?= number_format($prod['price'], 2); ?></span>
                            <?php if ($prod['original_price'] > $prod['price']): ?>
                              <span class="product-original-price text-decoration-line-through small text-muted">$<?= number_format($prod['original_price'], 2); ?></span>
                            <?php endif; ?>
                          </div>
                          <button class="btn btn-sm btn-primary-grad add-to-cart-btn px-3" data-product-id="<?= $prod['id']; ?>">
                            <i class="fa fa-plus me-1"></i> Add
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php
              }
          } else {
              echo '<p class="text-muted text-center col-12">No trending products found.</p>';
          }
      } catch (PDOException $e) {
          echo '<div class="alert alert-danger col-12">Error: ' . $e->getMessage() . '</div>';
      }
      ?>
    </div>
  </div>
</section>

<!-- Latest Arrivals -->
<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4">
      <div>
        <h2 class="fw-bold text-dark mb-1">New Arrivals</h2>
        <p class="text-muted mb-0 small">Fresh stock items added recently</p>
      </div>
      <a href="products.php" class="text-decoration-none fw-semibold small">View All <i class="fa fa-arrow-right ms-1"></i></a>
    </div>
    
    <div class="row g-4">
      <?php
      try {
          $latest_stmt = $conn->query("SELECT * FROM products WHERE status = 1 ORDER BY id DESC LIMIT 4");
          $latest_products = $latest_stmt->fetchAll();
          
          if ($latest_products) {
              foreach ($latest_products as $prod) {
                  ?>
                  <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="product-card">
                      <div class="product-img-wrapper">
                        <span class="product-badge bg-dark">New</span>
                        <?php if ($prod['original_price'] > $prod['price']): ?>
                          <?php 
                          $disc = round((($prod['original_price'] - $prod['price']) / $prod['original_price']) * 100);
                          ?>
                          <span class="product-badge-discount">-<?= $disc; ?>%</span>
                        <?php endif; ?>
                        <a href="product-view.php?product=<?= $prod['slug']; ?>">
                          <?= getProductImage($prod['image'], $prod['name']); ?>
                        </a>
                      </div>
                      <div class="product-details">
                        <div>
                          <a href="product-view.php?product=<?= $prod['slug']; ?>" class="product-title"><?= htmlspecialchars($prod['name']); ?></a>
                          <div class="stars-rating small mb-2">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="far fa-star"></i>
                            <span class="text-muted small ms-1">(4.0)</span>
                          </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                          <div>
                            <span class="product-price">$<?= number_format($prod['price'], 2); ?></span>
                            <?php if ($prod['original_price'] > $prod['price']): ?>
                              <span class="product-original-price text-decoration-line-through small text-muted">$<?= number_format($prod['original_price'], 2); ?></span>
                            <?php endif; ?>
                          </div>
                          <button class="btn btn-sm btn-primary-grad add-to-cart-btn px-3" data-product-id="<?= $prod['id']; ?>">
                            <i class="fa fa-plus me-1"></i> Add
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php
              }
          } else {
              echo '<p class="text-muted text-center col-12">No products found.</p>';
          }
      } catch (PDOException $e) {
          echo '<div class="alert alert-danger col-12">Error: ' . $e->getMessage() . '</div>';
      }
      ?>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
