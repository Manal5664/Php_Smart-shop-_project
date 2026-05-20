<?php
$page_title = "Admin Dashboard";
require_once 'includes/header.php';

try {
    // Database statistics aggregations
    $totalOrders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn() ?? 0;
    $totalEarnings = $conn->query("SELECT SUM(total_price) FROM orders WHERE status = 1")->fetchColumn() ?? 0;
    $totalProducts = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn() ?? 0;
    $totalCategories = $conn->query("SELECT COUNT(*) FROM categories")->fetchColumn() ?? 0;
    $totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn() ?? 0;

    // Recent orders to show on dashboard
    $recent_stmt = $conn->query("SELECT * FROM orders ORDER BY id DESC LIMIT 5");
    $recent_orders = $recent_stmt->fetchAll();
} catch (PDOException $e) {
    die("Database aggregation error: " . $e->getMessage());
}
?>

<div class="row g-4 mb-4">
  <!-- Earnings Card -->
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div>
        <span class="text-muted small fw-semibold text-uppercase">Earnings (Completed)</span>
        <h3 class="fw-bold text-dark mt-1 mb-0">$<?= number_format($totalEarnings, 2); ?></h3>
      </div>
      <div class="stat-icon stat-icon-green">
        <i class="fa fa-dollar-sign"></i>
      </div>
    </div>
  </div>

  <!-- Orders Card -->
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div>
        <span class="text-muted small fw-semibold text-uppercase">Total Orders</span>
        <h3 class="fw-bold text-dark mt-1 mb-0"><?= $totalOrders; ?></h3>
      </div>
      <div class="stat-icon stat-icon-blue">
        <i class="fa fa-shopping-basket"></i>
      </div>
    </div>
  </div>

  <!-- Products Card -->
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div>
        <span class="text-muted small fw-semibold text-uppercase">Total Products</span>
        <h3 class="fw-bold text-dark mt-1 mb-0"><?= $totalProducts; ?></h3>
      </div>
      <div class="stat-icon stat-icon-purple">
        <i class="fa fa-boxes"></i>
      </div>
    </div>
  </div>

  <!-- Categories Card -->
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div>
        <span class="text-muted small fw-semibold text-uppercase">Categories</span>
        <h3 class="fw-bold text-dark mt-1 mb-0"><?= $totalCategories; ?></h3>
      </div>
      <div class="stat-icon stat-icon-orange">
        <i class="fa fa-folder-open"></i>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- Recent Orders Table (col-lg-8) -->
  <div class="col-lg-8">
    <div class="card card-custom border-0 shadow-sm">
      <div class="card-header card-header-custom bg-white d-flex justify-content-between align-items-center">
        <h5 class="fw-bold text-dark mb-0"><i class="fa fa-receipt text-primary me-2"></i>Recent Orders</h5>
        <a href="orders.php" class="btn btn-outline-primary btn-sm rounded-3">Manage Orders</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead class="table-light small text-uppercase">
              <tr>
                <th class="ps-4">Tracking No</th>
                <th>Client</th>
                <th>Paid</th>
                <th>Status</th>
                <th class="pe-4 text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($recent_orders)): ?>
                <?php foreach ($recent_orders as $order): ?>
                  <tr>
                    <td class="fw-semibold text-dark ps-4"><?= htmlspecialchars($order['tracking_no']); ?></td>
                    <td><?= htmlspecialchars($order['name']); ?></td>
                    <td class="fw-bold text-primary">$<?= number_format($order['total_price'], 2); ?></td>
                    <td>
                      <?php
                      $status = intval($order['status']);
                      if ($status === 0) {
                          echo '<span class="badge bg-warning-subtle text-warning">Pending</span>';
                      } elseif ($status === 1) {
                          echo '<span class="badge bg-success-subtle text-success">Completed</span>';
                      } elseif ($status === 2) {
                          echo '<span class="badge bg-danger-subtle text-danger">Cancelled</span>';
                      }
                      ?>
                    </td>
                    <td class="pe-4 text-end">
                      <a href="orders.php?tracking=<?= urlencode($order['tracking_no']); ?>" class="btn btn-light btn-sm py-1.5 px-3 rounded-pill border">Manage</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" class="text-center py-4 text-muted">No orders placed yet.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Info Panel (col-lg-4) -->
  <div class="col-lg-4">
    <div class="card card-custom border-0 shadow-sm mb-4">
      <div class="card-header card-header-custom bg-white">
        <h5 class="fw-bold text-dark mb-0"><i class="fa fa-users text-primary me-2"></i>Total Clients</h5>
      </div>
      <div class="card-body py-4 text-center">
        <div class="display-4 fw-bold text-primary mb-2"><?= $totalUsers; ?></div>
        <p class="text-muted small">Registered customers in SmartShop store database.</p>
        <a href="users.php" class="btn btn-primary-grad btn-sm px-4">Manage Customers</a>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
