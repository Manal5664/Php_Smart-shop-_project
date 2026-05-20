<?php
$page_title = "Shop Products";
require_once 'includes/header.php';

// Input filtering
$category_slug = isset($_GET['category']) ? validate_input($_GET['category']) : '';
$search_query = isset($_GET['search']) ? validate_input($_GET['search']) : '';

try {
    // --- Fetch Sidebar Categories with dynamic counts ---
    $sidebar_stmt = $conn->query("
        SELECT c.*, COUNT(p.id) as product_count 
        FROM categories c 
        LEFT JOIN products p ON c.id = p.category_id AND p.status = 1
        WHERE c.status = 1 
        GROUP BY c.id
    ");
    $sidebar_categories = $sidebar_stmt->fetchAll();

    // --- Build main products query ---
    $query = "
        SELECT p.*, c.name as category_name, c.slug as category_slug 
        FROM products p 
        INNER JOIN categories c ON p.category_id = c.id 
        WHERE p.status = 1 AND c.status = 1
    ";
    
    $params = [];
    if (!empty($category_slug)) {
        $query .= " AND c.slug = :category_slug";
        $params['category_slug'] = $category_slug;
    }
    
    if (!empty($search_query)) {
        $query .= " AND (p.name LIKE :search OR p.description LIKE :search)";
        $params['search'] = '%' . $search_query . '%';
    }

    $query .= " ORDER BY p.id DESC";
    
    $products_stmt = $conn->prepare($query);
    $products_stmt->execute($params);
    $products = $products_stmt->fetchAll();
    
    // Fetch active category name for header
    $active_category_name = "All Departments";
    if (!empty($category_slug)) {
        foreach ($sidebar_categories as $scat) {
            if ($scat['slug'] == $category_slug) {
                $active_category_name = $scat['name'];
                break;
            }
        }
    }
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>

<div class="py-5 bg-light">
  <div class="container">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
        <li class="breadcrumb-item"><a href="products.php" class="text-decoration-none">Shop</a></li>
        <?php if (!empty($category_slug)): ?>
          <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($active_category_name); ?></li>
        <?php else: ?>
          <li class="breadcrumb-item active" aria-current="page">All Products</li>
        <?php endif; ?>
      </ol>
    </nav>

    <div class="row g-4">
      <!-- Sidebar Filters (col-lg-3) -->
      <div class="col-lg-3">
        <div class="card card-custom border-0 shadow-sm mb-4">
          <div class="card-header card-header-custom">
            <h5 class="fw-bold mb-0"><i class="fa fa-filter text-primary me-2"></i>Departments</h5>
          </div>
          <div class="card-body p-0">
            <div class="list-group list-group-flush rounded-bottom-4">
              <a href="products.php<?php echo !empty($search_query) ? '?search='.urlencode($search_query) : ''; ?>" 
                 class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-0 <?php echo empty($category_slug) ? 'active bg-primary-subtle text-primary fw-bold' : 'text-dark'; ?>">
                <span><i class="fa fa-th-large me-2 text-muted"></i>All Departments</span>
              </a>
              
              <?php foreach ($sidebar_categories as $scat): ?>
                <?php
                // Preserve search param if filtering category
                $url = "products.php?category=" . $scat['slug'];
                if (!empty($search_query)) {
                    $url .= "&search=" . urlencode($search_query);
                }
                ?>
                <a href="<?= $url; ?>" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-0 <?php echo ($category_slug == $scat['slug']) ? 'active bg-primary-subtle text-primary fw-bold' : 'text-dark'; ?>">
                  <span>
                    <i class="fa fa-chevron-right me-2 text-muted small"></i>
                    <?= htmlspecialchars($scat['name']); ?>
                  </span>
                  <span class="badge rounded-pill bg-light text-dark shadow-sm px-2.5 py-1.5"><?= $scat['product_count']; ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Products Grid (col-lg-9) -->
      <div class="col-lg-9">
        <!-- Search Info -->
        <div class="card card-custom border-0 shadow-sm mb-4 p-3 d-flex flex-row justify-content-between align-items-center flex-wrap gap-2">
          <div>
            <h4 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($active_category_name); ?></h4>
            <p class="text-muted small mb-0">Showing <?= count($products); ?> products matching criteria</p>
          </div>
          <?php if (!empty($search_query)): ?>
            <div class="bg-primary-subtle px-3 py-1.5 rounded-pill text-primary small fw-semibold">
              Search: "<?= htmlspecialchars($search_query); ?>" 
              <a href="products.php<?php echo !empty($category_slug) ? '?category='.urlencode($category_slug) : ''; ?>" class="text-danger ms-2"><i class="fa fa-times-circle"></i></a>
            </div>
          <?php endif; ?>
        </div>

        <!-- Catalog List -->
        <div class="row g-4">
          <?php if ($products): ?>
            <?php foreach ($products as $prod): ?>
              <div class="col-sm-6 col-md-4">
                <div class="product-card">
                  <div class="product-img-wrapper">
                    <?php if ($prod['popular']): ?>
                      <span class="product-badge">Trending</span>
                    <?php endif; ?>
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
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12 text-center py-5">
              <div class="bg-white p-5 rounded-4 shadow-sm">
                <i class="fa fa-search-minus text-muted display-1 mb-3 opacity-50"></i>
                <h5 class="fw-bold text-dark">No Products Found</h5>
                <p class="text-muted">We couldn't find any products matching your search or filters.</p>
                <a href="products.php" class="btn btn-primary-grad mt-2">Clear All Filters</a>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
