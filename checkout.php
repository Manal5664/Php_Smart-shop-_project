<?php
$page_title = "Checkout";
require_once 'includes/header.php';

// Force authentication for checkout
if (!isset($_SESSION['auth'])) {
    redirect('login.php', 'Please log in to your account to proceed to checkout.');
}

$userId = $_SESSION['auth_user']['id'];

try {
    // Check if cart is empty
    $cart_stmt = $conn->prepare("
        SELECT c.product_qty, p.id as pid, p.name, p.price, p.quantity as stock 
        FROM cart c 
        INNER JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = :user_id AND p.status = 1
    ");
    $cart_stmt->execute(['user_id' => $userId]);
    $cartItems = $cart_stmt->fetchAll();

    if (empty($cartItems)) {
        redirect('products.php', 'Your shopping cart is empty. Add products to checkout.');
    }

    // Fetch user profile details for pre-filling form
    $user_stmt = $conn->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
    $user_stmt->execute(['id' => $userId]);
    $userDetails = $user_stmt->fetch();
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

// Order Submission Logic
if (isset($_POST['place_order_btn'])) {
    $name = validate_input($_POST['name']);
    $email = validate_input($_POST['email']);
    $phone = validate_input($_POST['phone']);
    $address = validate_input($_POST['address']);
    $pincode = validate_input($_POST['pincode']);
    $payment_mode = validate_input($_POST['payment_mode']);
    $comments = validate_input($_POST['comments']);

    if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($pincode) || empty($payment_mode)) {
        $_SESSION['message'] = "Please fill in all mandatory billing fields.";
    } else {
        try {
            // Start Transaction to guarantee atomic operations (all-or-nothing)
            $conn->beginTransaction();

            // Calculate grand total and double check stock levels
            $grandTotal = 0;
            foreach ($cartItems as $item) {
                // Fetch fresh stock level to avoid race conditions
                $stock_stmt = $conn->prepare("SELECT quantity, name FROM products WHERE id = :id FOR UPDATE");
                $stock_stmt->execute(['id' => $item['pid']]);
                $fresh_prod = $stock_stmt->fetch();
                
                if (intval($fresh_prod['quantity']) < intval($item['product_qty'])) {
                    throw new Exception("Product '" . $fresh_prod['name'] . "' only has " . $fresh_prod['quantity'] . " items left in stock. Adjust your cart.");
                }
                
                $grandTotal += $item['price'] * $item['product_qty'];
            }

            // Create tracking number
            $tracking_no = "SS-" . rand(100000, 999999) . time();

            // Insert into orders table
            $ins_order = $conn->prepare("
                INSERT INTO orders (tracking_no, user_id, name, email, phone, address, pincode, total_price, payment_mode, status, comments) 
                VALUES (:tracking_no, :user_id, :name, :email, :phone, :address, :pincode, :total, :paymode, 0, :comments)
            ");
            
            $ins_order->execute([
                'tracking_no' => $tracking_no,
                'user_id' => $userId,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'pincode' => $pincode,
                'total' => $grandTotal,
                'paymode' => $payment_mode,
                'comments' => $comments
            ]);
            
            $orderId = $conn->lastInsertId();

            // Insert order items & subtract stock quantities
            foreach ($cartItems as $item) {
                $ins_item = $conn->prepare("
                    INSERT INTO order_items (order_id, product_id, price, qty) 
                    VALUES (:order_id, :product_id, :price, :qty)
                ");
                $ins_item->execute([
                    'order_id' => $orderId,
                    'product_id' => $item['pid'],
                    'price' => $item['price'],
                    'qty' => $item['product_qty']
                ]);

                // Update product quantity stock
                $upd_stock = $conn->prepare("UPDATE products SET quantity = quantity - :qty WHERE id = :id");
                $upd_stock->execute([
                    'qty' => $item['product_qty'],
                    'id' => $item['pid']
                ]);
            }

            // Insert payment ledger
            $ins_payment = $conn->prepare("
                INSERT INTO payments (order_id, payment_mode, amount, status) 
                VALUES (:order_id, :paymode, :amount, :status)
            ");
            
            $payment_status = ($payment_mode === "COD") ? "Pending" : "Completed";
            $ins_payment->execute([
                'order_id' => $orderId,
                'paymode' => $payment_mode,
                'amount' => $grandTotal,
                'status' => $payment_status
            ]);

            // Clear Cart in database for user
            $clear_cart = $conn->prepare("DELETE FROM cart WHERE user_id = :user_id");
            $clear_cart->execute(['user_id' => $userId]);

            // Commit Transaction
            $conn->commit();

            redirect('my-orders.php', 'Order placed successfully! Tracking Number: ' . $tracking_no);

        } catch (Exception $e) {
            // Roll back if error occurred
            $conn->rollBack();
            $_SESSION['message'] = "Order Placement Failed: " . $e->getMessage();
        }
    }
}
?>

<div class="py-5 bg-light">
  <div class="container animate-fade-in">
    <h2 class="fw-bold text-dark mb-4"><i class="fa fa-receipt text-primary me-2"></i>Checkout</h2>
    
    <form action="checkout.php" method="POST">
      <div class="row g-4">
        <!-- Billing Details Form (col-lg-7) -->
        <div class="col-lg-7">
          <div class="card card-custom border-0 shadow-sm p-4">
            <h4 class="fw-bold text-dark mb-4">Billing & Shipping Details</h4>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label small fw-semibold text-muted">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="name" required class="form-control form-control-custom" placeholder="John Doe" value="<?= htmlspecialchars($userDetails['name']); ?>">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label small fw-semibold text-muted">Email Address <span class="text-danger">*</span></label>
                <input type="email" name="email" required class="form-control form-control-custom" placeholder="john@example.com" value="<?= htmlspecialchars($userDetails['email']); ?>">
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label small fw-semibold text-muted">Phone Number <span class="text-danger">*</span></label>
                <input type="text" name="phone" required class="form-control form-control-custom" placeholder="1234567890" value="<?= htmlspecialchars($userDetails['phone']); ?>">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label small fw-semibold text-muted">Pincode / Postal Code <span class="text-danger">*</span></label>
                <input type="text" name="pincode" required class="form-control form-control-custom" placeholder="100001">
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label small fw-semibold text-muted">Full Shipping Address <span class="text-danger">*</span></label>
              <textarea name="address" required rows="3" class="form-control form-control-custom" placeholder="Apartment, Street Name, City, State, Country"><?= htmlspecialchars($userDetails['address']); ?></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-semibold text-muted">Special Order Notes (Optional)</label>
              <textarea name="comments" rows="2" class="form-control form-control-custom" placeholder="E.g., Deliver after 5 PM, leave with neighbor..."></textarea>
            </div>
          </div>
        </div>

        <!-- Order Summary & Payment Mode (col-lg-5) -->
        <div class="col-lg-5">
          <div class="card card-custom border-0 shadow-sm p-4 mb-4">
            <h4 class="fw-bold text-dark mb-3">Your Items</h4>
            <hr class="border-secondary opacity-25">
            
            <div class="max-height-list mb-3" style="max-height: 240px; overflow-y: auto;">
              <?php 
              $grandTotal = 0;
              foreach ($cartItems as $item): 
                  $subtotal = $item['price'] * $item['product_qty'];
                  $grandTotal += $subtotal;
              ?>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div class="pe-2">
                    <span class="fw-semibold text-dark small"><?= htmlspecialchars($item['name']); ?></span>
                    <div class="text-muted small">Qty: <?= $item['product_qty']; ?> x $<?= number_format($item['price'], 2); ?></div>
                  </div>
                  <span class="fw-bold text-dark text-nowrap">$<?= number_format($subtotal, 2); ?></span>
                </div>
              <?php endforeach; ?>
            </div>
            
            <hr class="border-secondary opacity-25">
            
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="text-muted">Subtotal</span>
              <span class="fw-semibold text-dark">$<?= number_format($grandTotal, 2); ?></span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="text-muted">Shipping</span>
              <span class="text-success fw-semibold">FREE</span>
            </div>
            
            <hr class="border-secondary opacity-25">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
              <h5 class="fw-bold text-dark mb-0">Grand Total</h5>
              <h4 class="fw-bold text-primary mb-0">$<?= number_format($grandTotal, 2); ?></h4>
            </div>
          </div>

          <div class="card card-custom border-0 shadow-sm p-4">
            <h4 class="fw-bold text-dark mb-3">Payment Method</h4>
            <hr class="border-secondary opacity-25">
            
            <div class="form-check p-3 border rounded-3 mb-3 bg-light">
              <input class="form-check-input ms-0 me-2" type="radio" name="payment_mode" id="paymentModeCOD" value="COD" checked>
              <label class="form-check-label fw-bold text-dark" for="paymentModeCOD">
                Cash On Delivery (COD)
              </label>
              <div class="text-muted small ms-4">Pay in cash when the delivery agent arrives at your door.</div>
            </div>

            <div class="form-check p-3 border rounded-3 mb-4 opacity-50">
              <input class="form-check-input ms-0 me-2" type="radio" name="payment_mode" id="paymentModeOnline" value="Online" disabled>
              <label class="form-check-label fw-bold text-dark" for="paymentModeOnline">
                Credit Card / UPI (Online) <span class="badge bg-secondary small text-uppercase py-1">Unavailable</span>
              </label>
              <div class="text-muted small ms-4">Secure digital payment gateway (currently under maintenance).</div>
            </div>

            <button type="submit" name="place_order_btn" class="btn btn-primary-grad w-100 py-3 text-uppercase fw-bold letter-spacing-1">
              Place Order <i class="fa fa-check-circle ms-2"></i>
            </button>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
