<?php
$page_title = "Product Details";
require_once 'includes/header.php';

if (isset($_GET['product'])) {
    $product_slug = validate_input($_GET['product']);
    
    try {
        // Fetch product with category info
        $stmt = $conn->prepare("
            SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            INNER JOIN categories c ON p.category_id = c.id 
            WHERE p.slug = :slug AND p.status = 1 LIMIT 1
        ");
        $stmt->execute(['slug' => $product_slug]);
        $product = $stmt->fetch();
        
        if (!$product) {
            redirect('products.php', 'Requested product could not be found.');
        }
    } catch (PDOException $e) {
        redirect('products.php', 'Error retrieving product data: ' . $e->getMessage());
    }
} else {
    redirect('products.php');
}

$page_title = $product['name'];
?>

<div class="py-5 bg-light">
  <div class="container animate-fade-in">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
        <li class="breadcrumb-item"><a href="products.php" class="text-decoration-none">Shop</a></li>
        <li class="breadcrumb-item"><a href="products.php?category=<?= $product['category_slug']; ?>" class="text-decoration-none"><?= htmlspecialchars($product['category_name']); ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['name']); ?></li>
      </ol>
    </nav>

    <!-- Product Card View -->
    <div class="card card-custom border-0 shadow-sm p-4">
      <div class="row g-4 lg-g-5">
        <!-- Image Area -->
        <div class="col-md-6 col-lg-5">
          <div class="product-img-wrapper border rounded-4 bg-white" style="padding-top: 100%; position: relative;">
            <?= getProductImage($product['image'], $product['name'], "img-fluid rounded-4"); ?>
          </div>
        </div>
        
        <!-- Details Area -->
        <div class="col-md-6 col-lg-7 d-flex flex-column justify-content-between">
          <div>
            <div class="mb-2">
              <span class="badge bg-primary-subtle text-primary py-2 px-3 fw-semibold small rounded-pill"><?= htmlspecialchars($product['category_name']); ?></span>
              <?php if ($product['popular']): ?>
                <span class="badge bg-warning-subtle text-warning py-2 px-3 fw-semibold small rounded-pill ms-1">Popular Choice</span>
              <?php endif; ?>
            </div>
            
            <h1 class="fw-bold text-dark mb-2 h2"><?= htmlspecialchars($product['name']); ?></h1>
            
            <!-- Ratings -->
            <div class="stars-rating mb-4 d-flex align-items-center gap-1">
              <i class="fa fa-star fs-6"></i>
              <i class="fa fa-star fs-6"></i>
              <i class="fa fa-star fs-6"></i>
              <i class="fa fa-star fs-6"></i>
              <i class="fa fa-star-half-alt fs-6"></i>
              <span class="text-muted small ms-2">4.5 Rating (12 Customer Reviews)</span>
            </div>
            
            <hr class="border-secondary opacity-25">
            
            <!-- Price Display -->
            <div class="my-4">
              <span class="display-6 fw-bold text-primary me-2">$<?= number_format($product['price'], 2); ?></span>
              <?php if ($product['original_price'] > $product['price']): ?>
                <span class="text-decoration-line-through text-muted fs-4 fw-normal">$<?= number_format($product['original_price'], 2); ?></span>
                <?php 
                $disc = round((($product['original_price'] - $product['price']) / $product['original_price']) * 100);
                ?>
                <span class="badge bg-danger ms-2 py-2 px-3 rounded-pill">-<?= $disc; ?>% OFF</span>
              <?php endif; ?>
            </div>
            
            <!-- Description -->
            <div class="mb-4">
              <h5 class="fw-bold text-dark mb-2">Overview</h5>
              <p class="text-muted leading-relaxed"><?= nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>
            
            <!-- Stock Status -->
            <div class="mb-4">
              <span class="fw-semibold text-dark">Availability: </span>
              <?php if ($product['quantity'] > 0): ?>
                <span class="badge bg-success-subtle text-success py-1.5 px-3 rounded-pill fw-bold"><i class="fa fa-check-circle me-1"></i> In Stock (<?= $product['quantity']; ?> remaining)</span>
              <?php else: ?>
                <span class="badge bg-danger-subtle text-danger py-1.5 px-3 rounded-pill fw-bold"><i class="fa fa-times-circle me-1"></i> Out of Stock</span>
              <?php endif; ?>
            </div>
          </div>
          
          <!-- Actions -->
          <div class="mt-4">
            <?php if ($product['quantity'] > 0): ?>
              <div class="row align-items-center g-3">
                <div class="col-auto">
                  <div class="quantity-control shadow-sm">
                    <button class="quantity-btn qty-decrement" type="button"><i class="fa fa-minus"></i></button>
                    <input type="text" class="quantity-input" value="1" max="<?= $product['quantity']; ?>" readonly>
                    <button class="quantity-btn qty-increment" type="button"><i class="fa fa-plus"></i></button>
                  </div>
                </div>
                <div class="col-sm-6">
                  <button class="btn btn-primary-grad add-to-cart-btn w-100 py-2.5 fs-5" data-product-id="<?= $product['id']; ?>">
                    <i class="fa fa-shopping-cart me-2"></i> Add to Cart
                  </button>
                </div>
              </div>
            <?php else: ?>
              <button class="btn btn-secondary w-100 py-2.5 fs-5" disabled>
                <i class="fa fa-ban me-2"></i> Out of Stock
              </button>
            <?php endif; ?>
          </div>
          
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
