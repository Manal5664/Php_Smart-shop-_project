<?php
$page_title = "Manage Categories";
require_once 'includes/header.php';

// Check if we are editing a category
$is_edit = false;
$edit_cat = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    try {
        $edit_stmt = $conn->prepare("SELECT * FROM categories WHERE id = :id LIMIT 1");
        $edit_stmt->execute(['id' => $edit_id]);
        $edit_cat = $edit_stmt->fetch();
        if ($edit_cat) {
            $is_edit = true;
        } else {
            $_SESSION['message'] = "Category to edit was not found.";
        }
    } catch (PDOException $e) {
        $_SESSION['message'] = "DB Error: " . $e->getMessage();
    }
}

// Fetch all categories to populate listing table
try {
    $categories = $conn->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();
} catch (PDOException $e) {
    die("Database retrieval error: " . $e->getMessage());
}
?>

<div class="row g-4 animate-fade-in">
  
  <!-- Categories Table Listing (col-lg-8) -->
  <div class="col-lg-8">
    <div class="card card-custom border-0 shadow-sm">
      <div class="card-header card-header-custom bg-white">
        <h5 class="fw-bold text-dark mb-0"><i class="fa fa-folder text-primary me-2"></i>Categories Library</h5>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead class="table-light small text-uppercase">
              <tr>
                <th class="ps-4">Image</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Status</th>
                <th class="pe-4 text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $cat): ?>
                  <tr>
                    <td class="ps-4">
                      <div class="border rounded-2 overflow-hidden bg-light d-inline-block" style="width: 50px; height: 50px;">
                        <!-- Using category display image helper -->
                        <?= getCategoryImage($cat['image'], $cat['name'], "admin-thumb-img"); ?>
                      </div>
                    </td>
                    <td class="fw-semibold text-dark"><?= htmlspecialchars($cat['name']); ?></td>
                    <td class="text-muted small">/<?= htmlspecialchars($cat['slug']); ?></td>
                    <td>
                      <?php if ($cat['status'] == 1): ?>
                        <span class="badge bg-success-subtle text-success py-1 px-2.5 rounded">Visible</span>
                      <?php else: ?>
                        <span class="badge bg-secondary-subtle text-secondary py-1 px-2.5 rounded">Hidden</span>
                      <?php endif; ?>
                    </td>
                    <td class="pe-4 text-end">
                      <a href="categories.php?edit=<?= $cat['id']; ?>" class="btn btn-sm btn-outline-primary me-1 py-1 px-2.5 rounded-3"><i class="fa fa-edit"></i></a>
                      <a href="categories-code.php?delete=<?= $cat['id']; ?>" 
                         onclick="return confirm('Are you sure you want to delete this category? Deleting it will delete all products under it!');" 
                         class="btn btn-sm btn-outline-danger py-1 px-2.5 rounded-3"><i class="fa fa-trash-alt"></i></a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" class="text-center py-4 text-muted">No categories created yet.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Add/Edit Category Form (col-lg-4) -->
  <div class="col-lg-4">
    <div class="card card-custom border-0 shadow-sm">
      <div class="card-header card-header-custom bg-white">
        <h5 class="fw-bold text-dark mb-0">
          <?= $is_edit ? '<i class="fa fa-edit text-warning me-2"></i>Edit Category' : '<i class="fa fa-plus-circle text-primary me-2"></i>Add Category'; ?>
        </h5>
      </div>
      <div class="card-body p-4">
        
        <form action="categories-code.php" method="POST" enctype="multipart/form-data">
          
          <?php if ($is_edit): ?>
            <input type="hidden" name="category_id" value="<?= $edit_cat['id']; ?>">
            <input type="hidden" name="old_image" value="<?= $edit_cat['image']; ?>">
          <?php endif; ?>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-muted">Category Name <span class="text-danger">*</span></label>
            <input type="text" name="name" required class="form-control form-control-custom" placeholder="Electronics" value="<?= $is_edit ? htmlspecialchars($edit_cat['name']) : ''; ?>">
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-muted">URL Slug (Optional)</label>
            <input type="text" name="slug" class="form-control form-control-custom" placeholder="electronics" value="<?= $is_edit ? htmlspecialchars($edit_cat['slug']) : ''; ?>">
            <div class="form-text small text-muted">Auto-generated from name if left empty.</div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-muted">Description</label>
            <textarea name="description" rows="3" class="form-control form-control-custom" placeholder="Brief outline..."><?= $is_edit ? htmlspecialchars($edit_cat['description']) : ''; ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-muted">Banner Image</label>
            <input type="file" name="image" class="form-control form-control-custom">
            
            <?php if ($is_edit && !empty($edit_cat['image'])): ?>
              <div class="mt-2.5">
                <span class="small text-muted d-block mb-1">Current Image:</span>
                <img src="../assets/images/<?= $edit_cat['image']; ?>" alt="Category Image" class="img-thumbnail rounded" style="max-height: 80px;">
              </div>
            <?php endif; ?>
          </div>

          <div class="form-check form-switch mb-4 p-0 ps-5">
            <input class="form-check-input ms-n5 me-2" type="checkbox" name="status" id="catStatus" <?= (!$is_edit || $edit_cat['status'] == 1) ? 'checked' : ''; ?>>
            <label class="form-check-label fw-semibold text-dark" for="catStatus">Visible on Frontend Store</label>
          </div>

          <div class="d-flex gap-2">
            <?php if ($is_edit): ?>
              <button type="submit" name="update_category_btn" class="btn btn-warning w-100 py-2 fw-semibold text-dark">Save Changes</button>
              <a href="categories.php" class="btn btn-light border w-100 py-2 fw-semibold text-muted">Cancel</a>
            <?php else: ?>
              <button type="submit" name="add_category_btn" class="btn btn-primary-grad w-100 py-2 fw-semibold">Create Category</button>
            <?php endif; ?>
          </div>

        </form>

      </div>
    </div>
  </div>

</div>

<?php require_once 'includes/footer.php'; ?>
