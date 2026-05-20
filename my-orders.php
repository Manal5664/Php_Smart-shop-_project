<?php
$page_title = "My Orders";
require_once 'includes/header.php';

// Force authentication
if (!isset($_SESSION['auth'])) {
    redirect('login.php', 'Please log in to view your orders.');
}

$userId = $_SESSION['auth_user']['id'];

try {
    // Retrieve all orders for the active user
    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = :user_id ORDER BY id DESC");
    $stmt->execute(['user_id' => $userId]);
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    $_SESSION['message'] = "Error loading orders: " . $e->getMessage();
    $orders = [];
}
?>

<div class="py-5 bg-light">
  <div class="container animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold text-dark mb-0"><i class="fa fa-history text-primary me-2"></i>My Orders</h2>
      <a href="products.php" class="btn btn-outline-custom btn-sm"><i class="fa fa-shopping-bag me-1"></i>Shop More</a>
    </div>

    <div class="card card-custom border-0 shadow-sm p-4">
      <?php if (!empty($orders)): ?>
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr class="text-muted small text-uppercase">
                <th>Tracking No</th>
                <th>Order Date</th>
                <th>Payment Mode</th>
                <th>Grand Total</th>
                <th>Status</th>
                <th class="text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($orders as $order): ?>
                <tr>
                  <td class="fw-bold text-dark"><?= htmlspecialchars($order['tracking_no']); ?></td>
                  <td class="text-muted small"><?= date('d M Y, h:i A', strtotime($order['created_at'])); ?></td>
                  <td>
                    <span class="badge bg-light text-dark border px-2.5 py-1.5"><?= htmlspecialchars($order['payment_mode']); ?></span>
                  </td>
                  <td class="fw-bold text-primary">$<?= number_format($order['total_price'], 2); ?></td>
                  <td>
                    <?php 
                    $status_val = intval($order['status']);
                    if ($status_val === 0) {
                        echo '<span class="badge bg-warning-subtle text-warning py-1.5 px-3 rounded-pill fw-semibold"><i class="fa fa-clock me-1"></i>Pending</span>';
                    } elseif ($status_val === 1) {
                        echo '<span class="badge bg-success-subtle text-success py-1.5 px-3 rounded-pill fw-semibold"><i class="fa fa-check-circle me-1"></i>Completed</span>';
                    } elseif ($status_val === 2) {
                        echo '<span class="badge bg-danger-subtle text-danger py-1.5 px-3 rounded-pill fw-semibold"><i class="fa fa-times-circle me-1"></i>Cancelled</span>';
                    }
                    ?>
                  </td>
                  <td class="text-end">
                    <a href="view-order.php?t=<?= urlencode($order['tracking_no']); ?>" class="btn btn-primary-grad btn-sm py-1.5 px-3">
                      View Invoice
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="text-center py-5">
          <i class="fa fa-receipt text-muted display-2 mb-3 opacity-30"></i>
          <h5 class="fw-bold text-dark">No Orders Found</h5>
          <p class="text-muted">You haven't placed any orders yet.</p>
          <a href="products.php" class="btn btn-primary-grad mt-2 px-4">Place Your First Order</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
