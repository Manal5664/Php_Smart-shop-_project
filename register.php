<?php
$page_title = "Register";
require_once 'includes/header.php';

// Redirect if already logged in
if (isset($_SESSION['auth'])) {
    redirect('index.php', 'You are already logged in.');
}

if (isset($_POST['register_btn'])) {
    $name = validate_input($_POST['name']);
    $email = validate_input($_POST['email']);
    $phone = validate_input($_POST['phone']);
    $address = validate_input($_POST['address']);
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($password)) {
        $_SESSION['message'] = "All fields are required.";
    } elseif ($password !== $cpassword) {
        $_SESSION['message'] = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $_SESSION['message'] = "Password must be at least 6 characters long.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "Please enter a valid email address.";
    } else {
        try {
            // Check if email already exists
            $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = :email");
            $checkEmail->execute(['email' => $email]);
            
            if ($checkEmail->rowCount() > 0) {
                $_SESSION['message'] = "Email is already registered. Try logging in.";
            } else {
                // Hash the password securely using bcrypt
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert user
                $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, address) VALUES (:name, :email, :password, :phone, :address)");
                $status = $stmt->execute([
                    'name' => $name,
                    'email' => $email,
                    'password' => $hashed_password,
                    'phone' => $phone,
                    'address' => $address
                ]);

                if ($status) {
                    redirect('login.php', 'Registration successful! You can now log in.');
                } else {
                    $_SESSION['message'] = "Something went wrong. Please try again.";
                }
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
      <div class="col-md-6 col-lg-5">
        <div class="card card-custom border-0 shadow-lg animate-fade-in">
          <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
              <h2 class="fw-bold text-dark mb-1">Create Account</h2>
              <p class="text-muted small">Join SmartShop to explore and shop exclusive items</p>
            </div>
            
            <form action="register.php" method="POST">
              <div class="mb-3">
                <label class="form-label small fw-semibold text-muted">Full Name</label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa fa-user"></i></span>
                  <input type="text" name="name" required class="form-control form-control-custom border-start-0" placeholder="John Doe" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                </div>
              </div>
              
              <div class="mb-3">
                <label class="form-label small fw-semibold text-muted">Email Address</label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa fa-envelope"></i></span>
                  <input type="email" name="email" required class="form-control form-control-custom border-start-0" placeholder="john@example.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
              </div>
              
              <div class="mb-3">
                <label class="form-label small fw-semibold text-muted">Phone Number</label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa fa-phone"></i></span>
                  <input type="text" name="phone" required class="form-control form-control-custom border-start-0" placeholder="1234567890" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label small fw-semibold text-muted">Shipping Address</label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa fa-map-marker-alt"></i></span>
                  <textarea name="address" required rows="2" class="form-control form-control-custom border-start-0" placeholder="123 Street, City, Country"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                </div>
              </div>
              
              <div class="row">
                <div class="col-sm-6 mb-3">
                  <label class="form-label small fw-semibold text-muted">Password</label>
                  <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa fa-lock"></i></span>
                    <input type="password" name="password" required class="form-control form-control-custom border-start-0" placeholder="••••••••">
                  </div>
                </div>
                <div class="col-sm-6 mb-3">
                  <label class="form-label small fw-semibold text-muted">Confirm Password</label>
                  <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa fa-lock"></i></span>
                    <input type="password" name="cpassword" required class="form-control form-control-custom border-start-0" placeholder="••••••••">
                  </div>
                </div>
              </div>
              
              <button type="submit" name="register_btn" class="btn btn-primary-grad w-100 py-2.5 mt-3 text-uppercase fw-bold letter-spacing-1">Register Now</button>
            </form>
            
            <div class="text-center mt-4">
              <p class="small text-muted mb-0">Already have an account? <a href="login.php" class="text-primary fw-semibold text-decoration-none">Sign In</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
