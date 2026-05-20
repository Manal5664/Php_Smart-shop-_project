<?php
$page_title = "Order Details";
require_once 'includes/header.php';

// Force authentication
if (!isset($_SESSION['auth'])) {
    redirect('login.php', 'Please log in to view order details.');
}

$userId = $_SESSION['auth_user']['id'];

if (isset($_GET['t'])) {
    $tracking_no = validate_input($_GET['t']);

    try {
        // Fetch order details for the user
        $order_stmt = $conn->prepare("SELECT * FROM orders WHERE tracking_no = :tracking_no AND user_id = :user_id LIMIT 1");
        $order_stmt->execute([
            'tracking_no' => $tracking_no,
            'user_id' => $userId
        ]);
        $order = $order_stmt->fetch();

        if (!$order) {
            redirect('my-orders.php', 'The requested order details could not be found.');
        }

        // Fetch order items joined with product info
        $items_stmt = $conn->prepare("
            SELECT oi.price, oi.qty, p.name, p.slug, p.image 
            FROM order_items oi 
            INNER JOIN products p ON oi.product_id = p.id 
            WHERE oi.order_id = :order_id
        ");
        $items_stmt->execute(['order_id' => $order['id']]);
        $orderItems = $items_stmt->fetchAll();
    } catch (PDOException $e) {
        redirect('my-orders.php', 'Error loading order details: ' . $e->getMessage());
    }
} else {
    redirect('my-orders.php');
}
?>

<div class="py-5 bg-light">
  <div class="container animate-fade-in">
    <!-- Breadcrumbs -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
      <nav aria-label="breadcrumb" class="mb-0">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
          <li class="breadcrumb-item"><a href="my-orders.php" class="text-decoration-none">My Orders</a></li>
          <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($order['tracking_no']); ?></li>
        </ol>
      </nav>
      <a href="my-orders.php" class="btn btn-outline-secondary btn-sm"><i class="fa fa-chevron-left me-1"></i>Back to List</a>
    </div>

    <div class="row g-4">
      <!-- Shipping and Billing Details (col-lg-6) -->
      <div class="col-lg-5">
        <div class="card card-custom border-0 shadow-sm p-4 h-100">
          <h4 class="fw-bold text-dark mb-3">Delivery Information</h4>
          <hr class="border-secondary opacity-25">

          <div class="mb-3">
            <span class="text-muted small d-block">Recipient Name</span>
            <span class="fw-semibold text-dark"><?= htmlspecialchars($order['name']); ?></span>
          </div>
          <div class="mb-3">
            <span class="text-muted small d-block">Email Address</span>
            <span class="fw-semibold text-dark"><?= htmlspecialchars($order['email']); ?></span>
          </div>
          <div class="mb-3">
            <span class="text-muted small d-block">Phone Number</span>
            <span class="fw-semibold text-dark"><?= htmlspecialchars($order['phone']); ?></span>
          </div>
          <div class="mb-3">
            <span class="text-muted small d-block">Postal Code / Pincode</span>
            <span class="fw-semibold text-dark"><?= htmlspecialchars($order['pincode']); ?></span>
          </div>
          <div class="mb-3">
            <span class="text-muted small d-block">Full Shipping Address</span>
            <span class="fw-semibold text-dark"><?= nl2br(htmlspecialchars($order['address'])); ?></span>
          </div>
          <?php if (!empty($order['comments'])): ?>
            <div class="mb-3">
              <span class="text-muted small d-block">Order Instructions</span>
              <span class="text-muted italic">"<?= htmlspecialchars($order['comments']); ?>"</span>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Invoice Items (col-lg-7) -->
      <div class="col-lg-7">
        <div class="card card-custom border-0 shadow-sm p-4">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
              <span class="text-muted small d-block">Tracking Number</span>
              <h5 class="fw-bold text-dark mb-0"><?= htmlspecialchars($order['tracking_no']); ?></h5>
            </div>
            <div>
              <span class="text-muted small d-block text-lg-end">Order Status</span>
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
            </div>
          </div>
          <hr class="border-secondary opacity-25">

          <div class="table-responsive mb-4">
            <table class="table align-middle">
              <thead>
                <tr class="text-muted small text-uppercase">
                  <th>Product</th>
                  <th class="text-center">Price</th>
                  <th class="text-center">Quantity</th>
                  <th class="text-end">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($orderItems as $item): ?>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-3">
                        <div class="position-relative border rounded-3 bg-white overflow-hidden" style="width: 50px; height: 50px;">
                          <?= getProductImage($item['image'], $item['name'], "img-fluid h-100 w-100 object-fit-cover"); ?>
                        </div>
                        <span class="fw-semibold text-dark small"><?= htmlspecialchars($item['name']); ?></span>
                      </div>
                    </td>
                    <td class="text-center small">$<?= number_format($item['price'], 2); ?></td>
                    <td class="text-center small"><?= $item['qty']; ?></td>
                    <td class="text-end fw-bold text-dark">$<?= number_format($item['price'] * $item['qty'], 2); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <div class="row justify-content-end">
            <div class="col-md-6 col-lg-5">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small">Payment Mode:</span>
                <span class="badge bg-light text-dark border small"><?= htmlspecialchars($order['payment_mode']); ?></span>
              </div>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small">Shipping Rate:</span>
                <span class="text-success small fw-semibold">FREE</span>
              </div>
              <hr class="border-secondary opacity-25">
              <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold text-dark">Total Paid:</span>
                <span class="fw-bold text-primary fs-5">$<?= number_format($order['total_price'], 2); ?></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
