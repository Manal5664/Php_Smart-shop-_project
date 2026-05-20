<?php
$page_title = "Shopping Cart";
require_once 'includes/header.php';

$cartItems = [];

try {
    // Check if user is authenticated (DB cart)
    if (isset($_SESSION['auth'])) {
        $userId = $_SESSION['auth_user']['id'];
        $stmt = $conn->prepare("
            SELECT c.product_qty, p.id as pid, p.name, p.slug, p.image, p.price, p.quantity as stock 
            FROM cart c 
            INNER JOIN products p ON c.product_id = p.id 
            WHERE c.user_id = :user_id AND p.status = 1
        ");
        $stmt->execute(['user_id' => $userId]);
        $cartItems = $stmt->fetchAll();
    } 
    // Guest User (Session Cart)
    else {
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $productId => $item) {
                $stmt = $conn->prepare("
                    SELECT id as pid, name, slug, image, price, quantity as stock 
                    FROM products 
                    WHERE id = :id AND status = 1 LIMIT 1
                ");
                $stmt->execute(['id' => $productId]);
                $product = $stmt->fetch();
                if ($product) {
                    $product['product_qty'] = intval($item['qty']);
                    $cartItems[] = $product;
                }
            }
        }
    }
} catch (PDOException $e) {
    $_SESSION['message'] = "Failed to load cart items: " . $e->getMessage();
}
?>

<!-- Hidden element for custom.js to identify the cart page -->
<div id="cartPageIndicator" class="d-none"></div>

<div class="py-5 bg-light">
  <div class="container animate-fade-in">
    <h2 class="fw-bold text-dark mb-4"><i class="fa fa-shopping-cart text-primary me-2"></i>Your Shopping Cart</h2>

    <div class="row g-4">
      <?php if (!empty($cartItems)): ?>
        <!-- Cart Items List (col-lg-8) -->
        <div class="col-lg-8">
          <div class="card card-custom border-0 shadow-sm p-4">
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead>
                  <tr class="text-muted small text-uppercase">
                    <th>Product</th>
                    <th>Price</th>
                    <th class="text-center">Quantity</th>
                    <th>Subtotal</th>
                    <th class="text-end">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $grandTotal = 0;
                  foreach ($cartItems as $item): 
                      $subtotal = $item['price'] * $item['product_qty'];
                      $grandTotal += $subtotal;
                  ?>
                    <tr>
                      <td>
                        <div class="d-flex align-items-center gap-3">
                          <div class="position-relative border rounded-3 bg-white overflow-hidden" style="width: 60px; height: 60px;">
                            <?= getProductImage($item['image'], $item['name'], "img-fluid h-100 w-100 object-fit-cover"); ?>
                          </div>
                          <div>
                            <a href="product-view.php?product=<?= $item['slug']; ?>" class="text-dark fw-semibold text-decoration-none small d-block"><?= htmlspecialchars($item['name']); ?></a>
                            <span class="text-muted small">Max stock: <?= $item['stock']; ?></span>
                          </div>
                        </div>
                      </td>
                      <td>
                        <span class="fw-semibold text-dark">$<?= number_format($item['price'], 2); ?></span>
                      </td>
                      <td>
                        <div class="quantity-control mx-auto shadow-none border">
                          <button class="quantity-btn qty-decrement" type="button"><i class="fa fa-minus"></i></button>
                          <input type="text" class="quantity-input" data-product-id="<?= $item['pid']; ?>" value="<?= $item['product_qty']; ?>" max="<?= $item['stock']; ?>" readonly>
                          <button class="quantity-btn qty-increment" type="button"><i class="fa fa-plus"></i></button>
                        </div>
                      </td>
                      <td>
                        <span class="fw-bold text-primary">$<?= number_format($subtotal, 2); ?></span>
                      </td>
                      <td class="text-end">
                        <button class="btn btn-outline-danger btn-sm border-0 remove-item-btn" data-product-id="<?= $item['pid']; ?>" title="Remove Item">
                          <i class="fa fa-trash-alt"></i>
                        </button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Summary Side Card (col-lg-4) -->
        <div class="col-lg-4">
          <div class="card card-custom border-0 shadow-sm p-4">
            <h4 class="fw-bold text-dark mb-3">Order Summary</h4>
            <hr class="border-secondary opacity-25">
            
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="text-muted">Subtotal</span>
              <span class="fw-semibold text-dark">$<?= number_format($grandTotal, 2); ?></span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="text-muted">Shipping</span>
              <span class="text-success fw-semibold">FREE</span>
            </div>
            
            <hr class="border-secondary opacity-25">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
              <h5 class="fw-bold text-dark">Grand Total</h5>
              <h4 class="fw-bold text-primary">$<?= number_format($grandTotal, 2); ?></h4>
            </div>

            <a href="checkout.php" class="btn btn-primary-grad w-100 py-3 text-uppercase fw-bold letter-spacing-1">
              Proceed to Checkout <i class="fa fa-arrow-right ms-2"></i>
            </a>
            
            <div class="text-center mt-3">
              <a href="products.php" class="text-decoration-none small text-muted"><i class="fa fa-chevron-left me-1"></i> Continue Shopping</a>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div class="col-12 text-center py-5">
          <div class="bg-white p-5 rounded-4 shadow-sm">
            <i class="fa fa-shopping-cart text-muted display-1 mb-3 opacity-30"></i>
            <h4 class="fw-bold text-dark">Your Cart is Empty</h4>
            <p class="text-muted">Fill it with our premium smart items, clothing, or electronics!</p>
            <a href="products.php" class="btn btn-primary-grad mt-3 px-5 py-2.5">Shop New Arrivals</a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
