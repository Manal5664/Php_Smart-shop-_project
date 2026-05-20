<?php
$page_title = "Manage Orders";
require_once 'includes/header.php';

// --- UPDATE ORDER STATUS LOGIC ---
if (isset($_POST['update_order_status_btn'])) {
    $order_id = intval($_POST['order_id']);
    $status = intval($_POST['order_status']);
    $comments = validate_input($_POST['comments']);
    $tracking_no = validate_input($_POST['tracking_no']);

    try {
        // Fetch order details first to see if status is changing
        $check_stmt = $conn->prepare("SELECT status FROM orders WHERE id = :id LIMIT 1");
        $check_stmt->execute(['id' => $order_id]);
        $order_current = $check_stmt->fetch();

        if ($order_current) {
            // Update orders table
            $upd = $conn->prepare("UPDATE orders SET status = :status, comments = :comments WHERE id = :id");
            $res = $upd->execute(['status' => $status, 'comments' => $comments, 'id' => $order_id]);

            if ($res) {
                // If status changed to Completed (1), update payments status as well
                if ($status === 1) {
                    $upd_pay = $conn->prepare("UPDATE payments SET status = 'Completed' WHERE order_id = :order_id");
                    $upd_pay->execute(['order_id' => $order_id]);
                }
                
                $_SESSION['message'] = "Order status updated successfully!";
            } else {
                $_SESSION['message'] = "Failed to update order status.";
            }
        }
    } catch (PDOException $e) {
        $_SESSION['message'] = "Database Error: " . $e->getMessage();
    }
    
    redirect('orders.php?tracking=' . urlencode($tracking_no));
}

// --- DELETE ORDER LOGIC ---
if (isset($_GET['delete'])) {
    $order_id = intval($_GET['delete']);
    try {
        $del = $conn->prepare("DELETE FROM orders WHERE id = :id");
        $res = $del->execute(['id' => $order_id]);
        if ($res) {
            $_SESSION['message'] = "Order deleted successfully.";
        } else {
            $_SESSION['message'] = "Failed to delete order.";
        }
    } catch (PDOException $e) {
        $_SESSION['message'] = "Database Error: " . $e->getMessage();
    }
    redirect('orders.php');
}

// --- DETAIL VIEW MODE ---
$view_detail = false;
$order = null;
$orderItems = [];

if (isset($_GET['tracking'])) {
    $tracking_no = validate_input($_GET['tracking']);
    try {
        // Fetch specific order details
        $stmt = $conn->prepare("SELECT * FROM orders WHERE tracking_no = :tracking LIMIT 1");
        $stmt->execute(['tracking' => $tracking_no]);
        $order = $stmt->fetch();

        if ($order) {
            $view_detail = true;
            // Fetch ordered products details
            $items_stmt = $conn->prepare("
                SELECT oi.price, oi.qty, p.name, p.image 
                FROM order_items oi 
                INNER JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = :order_id
            ");
            $items_stmt->execute(['order_id' => $order['id']]);
            $orderItems = $items_stmt->fetchAll();
        } else {
            $_SESSION['message'] = "Requested order not found.";
        }
    } catch (PDOException $e) {
        $_SESSION['message'] = "DB Error: " . $e->getMessage();
    }
}

// --- FETCH ORDERS LIST ---
try {
    $orders = $conn->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll();
} catch (PDOException $e) {
    die("Database Connection Error: " . $e->getMessage());
}
?>

<?php if ($view_detail): ?>
  <!-- Detail View Page of a single order -->
  <div class="row g-4 animate-fade-in">
    <div class="col-12">
      <div class="card card-custom border-0 shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
          <div>
            <a href="orders.php" class="text-decoration-none small text-muted"><i class="fa fa-chevron-left me-1"></i> Back to Orders</a>
            <h4 class="fw-bold text-dark mt-1 mb-0">Order: <?= htmlspecialchars($order['tracking_no']); ?></h4>
          </div>
          <div>
            <a href="orders.php?delete=<?= $order['id']; ?>" onclick="return confirm('Are you sure you want to delete this order?');" class="btn btn-outline-danger btn-sm px-3 rounded-pill"><i class="fa fa-trash-alt me-1"></i> Delete Order</a>
          </div>
        </div>
        <hr class="border-secondary opacity-25">

        <div class="row g-4 mt-1">
          <!-- Client & Delivery Details -->
          <div class="col-md-4">
            <h6 class="fw-bold text-muted text-uppercase small mb-3">Delivery Information</h6>
            <div class="bg-light p-3 rounded-3">
              <p class="mb-2"><strong>Client:</strong> <?= htmlspecialchars($order['name']); ?></p>
              <p class="mb-2"><strong>Email:</strong> <?= htmlspecialchars($order['email']); ?></p>
              <p class="mb-2"><strong>Phone:</strong> <?= htmlspecialchars($order['phone']); ?></p>
              <p class="mb-2"><strong>Postal Code:</strong> <?= htmlspecialchars($order['pincode']); ?></p>
              <p class="mb-0"><strong>Address:</strong> <?= nl2br(htmlspecialchars($order['address'])); ?></p>
            </div>
          </div>

          <!-- Product Invoice Details -->
          <div class="col-md-5">
            <h6 class="fw-bold text-muted text-uppercase small mb-3">Purchase Details</h6>
            <div class="table-responsive bg-white border rounded-3 p-2">
              <table class="table table-sm align-middle mb-0">
                <thead>
                  <tr class="text-muted small">
                    <th>Item</th>
                    <th class="text-center">Price</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Total</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($orderItems as $item): ?>
                    <tr>
                      <td class="small fw-semibold"><?= htmlspecialchars($item['name']); ?></td>
                      <td class="text-center small">$<?= number_format($item['price'], 2); ?></td>
                      <td class="text-center small"><?= $item['qty']; ?></td>
                      <td class="text-end fw-bold small">$<?= number_format($item['price'] * $item['qty'], 2); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-3 px-1">
              <span class="fw-bold text-dark">Grand Total:</span>
              <span class="fw-bold text-primary fs-5">$<?= number_format($order['total_price'], 2); ?></span>
            </div>
          </div>

          <!-- Status Editor Card -->
          <div class="col-md-3">
            <h6 class="fw-bold text-muted text-uppercase small mb-3">Status Management</h6>
            <div class="card bg-light border-0 p-3">
              <form action="orders.php" method="POST">
                <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                <input type="hidden" name="tracking_no" value="<?= $order['tracking_no']; ?>">

                <div class="mb-3">
                  <label class="form-label small fw-semibold text-muted">Order Status</label>
                  <select name="order_status" class="form-select">
                    <option value="0" <?= ($order['status'] == 0) ? 'selected' : ''; ?>>Pending</option>
                    <option value="1" <?= ($order['status'] == 1) ? 'selected' : ''; ?>>Completed</option>
                    <option value="2" <?= ($order['status'] == 2) ? 'selected' : ''; ?>>Cancelled</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label small fw-semibold text-muted">Remarks / Comments</label>
                  <textarea name="comments" rows="3" class="form-control" placeholder="E.g., Out for delivery..."><?= htmlspecialchars($order['comments'] ?? ''); ?></textarea>
                </div>

                <button type="submit" name="update_order_status_btn" class="btn btn-primary-grad btn-sm w-100 py-2 fw-semibold">Save Status</button>
              </form>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

<?php else: ?>
  <!-- List View Page of all orders -->
  <div class="row g-4 animate-fade-in">
    <div class="col-12">
      <div class="card card-custom border-0 shadow-sm">
        <div class="card-header card-header-custom bg-white">
          <h5 class="fw-bold text-dark mb-0"><i class="fa fa-shopping-basket text-primary me-2"></i>Orders Dashboard</h5>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <thead class="table-light small text-uppercase">
                <tr>
                  <th class="ps-4">Tracking No</th>
                  <th>Customer</th>
                  <th>Total Paid</th>
                  <th>Order Date</th>
                  <th>Payment</th>
                  <th>Status</th>
                  <th class="pe-4 text-end">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($orders)): ?>
                  <?php foreach ($orders as $ord): ?>
                    <tr>
                      <td class="fw-bold text-dark ps-4"><?= htmlspecialchars($ord['tracking_no']); ?></td>
                      <td><?= htmlspecialchars($ord['name']); ?></td>
                      <td class="fw-bold text-primary">$<?= number_format($ord['total_price'], 2); ?></td>
                      <td class="text-muted small"><?= date('d M Y, h:i A', strtotime($ord['created_at'])); ?></td>
                      <td>
                        <span class="badge bg-light text-dark border"><?= htmlspecialchars($ord['payment_mode']); ?></span>
                      </td>
                      <td>
                        <?php 
                        $status = intval($ord['status']);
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
                        <a href="orders.php?tracking=<?= urlencode($ord['tracking_no']); ?>" class="btn btn-sm btn-outline-primary py-1 px-2.5 rounded-3">Manage</a>
                        <a href="orders.php?delete=<?= $ord['id']; ?>" onclick="return confirm('Are you sure you want to delete this order?');" class="btn btn-sm btn-outline-danger py-1 px-2.5 rounded-3"><i class="fa fa-trash-alt"></i></a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="7" class="text-center py-4 text-muted">No orders found.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
