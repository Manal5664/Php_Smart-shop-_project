<?php
$page_title = "Manage Products";
require_once 'includes/header.php';

// Check if editing a product
$is_edit = false;
$edit_prod = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    try {
        $edit_stmt = $conn->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
        $edit_stmt->execute(['id' => $edit_id]);
        $edit_prod = $edit_stmt->fetch();
        if ($edit_prod) {
            $is_edit = true;
        } else {
            $_SESSION['message'] = "Product to edit was not found.";
        }
    } catch (PDOException $e) {
        $_SESSION['message'] = "DB Error: " . $e->getMessage();
    }
}

// Fetch categories for the select dropdown
try {
    $categories = $conn->query("SELECT id, name FROM categories WHERE status = 1 ORDER BY name ASC")->fetchAll();
} catch (PDOException $e) {
    die("Error loading categories: " . $e->getMessage());
}

// Fetch all products joined with category names
try {
    $products = $conn->query("
        SELECT p.*, c.name as category_name 
        FROM products p 
        INNER JOIN categories c ON p.category_id = c.id 
        ORDER BY p.id DESC
    ")->fetchAll();
} catch (PDOException $e) {
    die("Error loading products: " . $e->getMessage());
}
?>

<div class="row g-4 animate-fade-in">
  
  <!-- Products Table Listing (col-lg-8) -->
  <div class="col-lg-8">
    <div class="card card-custom border-0 shadow-sm">
      <div class="card-header card-header-custom bg-white">
        <h5 class="fw-bold text-dark mb-0"><i class="fa fa-boxes text-primary me-2"></i>Inventory Library</h5>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead class="table-light small text-uppercase">
              <tr>
                <th class="ps-4">Image</th>
                <th>Product</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th class="pe-4 text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($products)): ?>
                <?php foreach ($products as $prod): ?>
                  <tr>
                    <td class="ps-4">
                      <div class="border rounded-2 overflow-hidden bg-light d-inline-block position-relative" style="width: 50px; height: 50px;">
                        <!-- Using product display helper -->
                        <?= getProductImage($prod['image'], $prod['name'], "admin-thumb-img w-100 h-100"); ?>
                      </div>
                    </td>
                    <td>
                      <span class="fw-semibold text-dark d-block"><?= htmlspecialchars($prod['name']); ?></span>
                      <?php if ($prod['popular'] == 1): ?>
                        <span class="badge bg-warning text-dark px-2 py-0.5 rounded-pill" style="font-size: 0.65rem;">Trending</span>
                      <?php endif; ?>
                    </td>
                    <td class="small text-muted"><?= htmlspecialchars($prod['category_name']); ?></td>
                    <td>
                      <span class="fw-bold text-primary">$<?= number_format($prod['price'], 2); ?></span>
                      <?php if ($prod['original_price'] > $prod['price']): ?>
                        <div class="text-decoration-line-through text-muted small" style="font-size: 0.75rem;">$<?= number_format($prod['original_price'], 2); ?></div>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($prod['quantity'] > 5): ?>
                        <span class="badge bg-success-subtle text-success"><?= $prod['quantity']; ?> pcs</span>
                      <?php elseif ($prod['quantity'] > 0): ?>
                        <span class="badge bg-warning-subtle text-warning"><?= $prod['quantity']; ?> Low Stock</span>
                      <?php else: ?>
                        <span class="badge bg-danger-subtle text-danger">Sold Out</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($prod['status'] == 1): ?>
                        <span class="badge bg-success-subtle text-success py-1 px-2 rounded">Active</span>
                      <?php else: ?>
                        <span class="badge bg-secondary-subtle text-secondary py-1 px-2 rounded">Hidden</span>
                      <?php endif; ?>
                    </td>
                    <td class="pe-4 text-end">
                      <a href="products.php?edit=<?= $prod['id']; ?>" class="btn btn-sm btn-outline-primary me-1 py-1 px-2.5 rounded-3"><i class="fa fa-edit"></i></a>
                      <a href="products-code.php?delete=<?= $prod['id']; ?>" 
                         onclick="return confirm('Are you sure you want to delete this product?');" 
                         class="btn btn-sm btn-outline-danger py-1 px-2.5 rounded-3"><i class="fa fa-trash-alt"></i></a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="7" class="text-center py-4 text-muted">No products found in the catalog.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Add/Edit Product Form (col-lg-4) -->
  <div class="col-lg-4">
    <div class="card card-custom border-0 shadow-sm">
      <div class="card-header card-header-custom bg-white">
        <h5 class="fw-bold text-dark mb-0">
          <?= $is_edit ? '<i class="fa fa-edit text-warning me-2"></i>Edit Product' : '<i class="fa fa-plus-circle text-primary me-2"></i>Add Product'; ?>
        </h5>
      </div>
      <div class="card-body p-4">
        
        <form action="products-code.php" method="POST" enctype="multipart/form-data">
          
          <?php if ($is_edit): ?>
            <input type="hidden" name="product_id" value="<?= $edit_prod['id']; ?>">
            <input type="hidden" name="old_image" value="<?= $edit_prod['image']; ?>">
          <?php endif; ?>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-muted">Select Category <span class="text-danger">*</span></label>
            <select name="category_id" required class="form-select form-control-custom">
              <option value="">Choose department...</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id']; ?>" <?= ($is_edit && $edit_prod['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                  <?= htmlspecialchars($cat['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-muted">Product Name <span class="text-danger">*</span></label>
            <input type="text" name="name" required class="form-control form-control-custom" placeholder="Smartwatch Max" value="<?= $is_edit ? htmlspecialchars($edit_prod['name']) : ''; ?>">
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-muted">URL Slug (Optional)</label>
            <input type="text" name="slug" class="form-control form-control-custom" placeholder="smartwatch-max" value="<?= $is_edit ? htmlspecialchars($edit_prod['slug']) : ''; ?>">
            <div class="form-text small text-muted">Auto-generated if left blank.</div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-muted">Description</label>
            <textarea name="description" rows="3" class="form-control form-control-custom" placeholder="Overview details..."><?= $is_edit ? htmlspecialchars($edit_prod['description']) : ''; ?></textarea>
          </div>

          <div class="row">
            <div class="col-6 mb-3">
              <label class="form-label small fw-semibold text-muted">Original Price ($)</label>
              <input type="number" step="0.01" name="original_price" required class="form-control form-control-custom" placeholder="149.99" value="<?= $is_edit ? $edit_prod['original_price'] : ''; ?>">
            </div>
            <div class="col-6 mb-3">
              <label class="form-label small fw-semibold text-muted">Selling Price ($) <span class="text-danger">*</span></label>
              <input type="number" step="0.01" name="price" required class="form-control form-control-custom" placeholder="99.99" value="<?= $is_edit ? $edit_prod['price'] : ''; ?>">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-muted">Stock Quantity <span class="text-danger">*</span></label>
            <input type="number" name="quantity" required class="form-control form-control-custom" placeholder="15" value="<?= $is_edit ? $edit_prod['quantity'] : ''; ?>">
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-muted">Product Image</label>
            <input type="file" name="image" class="form-control form-control-custom">
            
            <?php if ($is_edit && !empty($edit_prod['image'])): ?>
              <div class="mt-2.5">
                <span class="small text-muted d-block mb-1">Current Image:</span>
                <div class="border rounded p-1 bg-light d-inline-block" style="width: 80px; height: 80px; position: relative; overflow: hidden;">
                  <?= getProductImage($edit_prod['image'], $edit_prod['name'], "img-fluid h-100 w-100 object-fit-cover"); ?>
                </div>
              </div>
            <?php endif; ?>
          </div>

          <div class="row mb-4 pt-2">
            <div class="col-6">
              <div class="form-check form-switch p-0 ps-5">
                <input class="form-check-input ms-n5 me-2" type="checkbox" name="status" id="prodStatus" <?= (!$is_edit || $edit_prod['status'] == 1) ? 'checked' : ''; ?>>
                <label class="form-check-label fw-semibold text-dark" for="prodStatus">Visible</label>
              </div>
            </div>
            <div class="col-6">
              <div class="form-check form-switch p-0 ps-5">
                <input class="form-check-input ms-n5 me-2" type="checkbox" name="popular" id="prodPopular" <?= ($is_edit && $edit_prod['popular'] == 1) ? 'checked' : ''; ?>>
                <label class="form-check-label fw-semibold text-dark" for="prodPopular">Popular</label>
              </div>
            </div>
          </div>

          <div class="d-flex gap-2">
            <?php if ($is_edit): ?>
              <button type="submit" name="update_product_btn" class="btn btn-warning w-100 py-2 fw-semibold text-dark">Save Changes</button>
              <a href="products.php" class="btn btn-light border w-100 py-2 fw-semibold text-muted">Cancel</a>
            <?php else: ?>
              <button type="submit" name="add_product_btn" class="btn btn-primary-grad w-100 py-2 fw-semibold">Add Product</button>
            <?php endif; ?>
          </div>

        </form>

      </div>
    </div>
  </div>

</div>

<?php require_once 'includes/footer.php'; ?>
