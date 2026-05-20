<?php
$page_title = "Login";
require_once 'includes/header.php';

// Redirect if already logged in
if (isset($_SESSION['auth'])) {
    redirect('index.php', 'You are already logged in.');
}

if (isset($_POST['login_btn'])) {
    $email = validate_input($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $_SESSION['message'] = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "Please enter a valid email address.";
    } else {
        try {
            // Find user by email
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // Set Session
                $_SESSION['auth'] = true;
                $_SESSION['auth_user'] = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'phone' => $user['phone']
                ];

                // --- Sync Guest Session Cart to Database Cart ---
                if (isset($_SESSION['cart']) && is_array($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                    foreach ($_SESSION['cart'] as $productId => $item) {
                        $qty = intval($item['qty']);
                        
                        // Check if product is already in database cart for this user
                        $checkCart = $conn->prepare("SELECT id, product_qty FROM cart WHERE user_id = :user_id AND product_id = :product_id");
                        $checkCart->execute([
                            'user_id' => $user['id'],
                            'product_id' => $productId
                        ]);

                        if ($checkCart->rowCount() > 0) {
                            $cartItem = $checkCart->fetch();
                            $newQty = $cartItem['product_qty'] + $qty;
                            
                            $updateCart = $conn->prepare("UPDATE cart SET product_qty = :qty WHERE id = :id");
                            $updateCart->execute(['qty' => $newQty, 'id' => $cartItem['id']]);
                        } else {
                            $insertCart = $conn->prepare("INSERT INTO cart (user_id, product_id, product_qty) VALUES (:user_id, :product_id, :qty)");
                            $insertCart->execute([
                                'user_id' => $user['id'],
                                'product_id' => $productId,
                                'qty' => $qty
                            ]);
                        }
                    }
                    // Clear Session Cart after successful synchronization
                    unset($_SESSION['cart']);
                }

                // Redirect to homepage or previous checkout
                redirect('index.php', 'Welcome back, ' . $user['name'] . '!');
            } else {
                $_SESSION['message'] = "Invalid email or password.";
            }
        } catch (PDOException $e) {
            $_SESSION['message'] = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<div class="py-5" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); min-height: 80vh; display: flex; align-items: center;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5 col-lg-4">
        <div class="card card-custom border-0 shadow-lg animate-fade-in">
          <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
              <h2 class="fw-bold text-dark mb-1">Sign In</h2>
              <p class="text-muted small">Access your account to check order status and shop</p>
            </div>
            
            <form action="login.php" method="POST">
              <div class="mb-3">
                <label class="form-label small fw-semibold text-muted">Email Address</label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa fa-envelope"></i></span>
                  <input type="email" name="email" required class="form-control form-control-custom border-start-0" placeholder="john@example.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
              </div>
              
              <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="form-label small fw-semibold text-muted mb-0">Password</label>
                  <a href="forgot-password.php" class="small text-decoration-none">Forgot Password?</a>
                </div>
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa fa-lock"></i></span>
                  <input type="password" name="password" required class="form-control form-control-custom border-start-0" placeholder="••••••••">
                </div>
              </div>
              
              <button type="submit" name="login_btn" class="btn btn-primary-grad w-100 py-2.5 text-uppercase fw-bold letter-spacing-1">Login</button>
            </form>
            
            <div class="text-center mt-4">
              <p class="small text-muted mb-0">Don't have an account? <a href="register.php" class="text-primary fw-semibold text-decoration-none">Sign Up</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
