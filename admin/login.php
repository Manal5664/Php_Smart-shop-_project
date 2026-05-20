<?php
require_once __DIR__ . '/../config/dbcon.php';

// Redirect if already logged in as admin
if (isset($_SESSION['admin_auth']) && $_SESSION['admin_auth'] === true) {
    redirect('index.php');
}

if (isset($_POST['admin_login_btn'])) {
    $username = validate_input($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $_SESSION['message'] = "Please fill in all credentials.";
    } else {
        try {
            // Check in admins table
            $stmt = $conn->prepare("SELECT * FROM admins WHERE username = :username LIMIT 1");
            $stmt->execute(['username' => $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                // Set Admin Sessions
                $_SESSION['admin_auth'] = true;
                $_SESSION['admin_user'] = [
                    'id' => $admin['id'],
                    'username' => $admin['username'],
                    'email' => $admin['email']
                ];

                redirect('index.php', 'Welcome back Admin!');
            } else {
                $_SESSION['message'] = "Invalid Admin credentials.";
            }
        } catch (PDOException $e) {
            $_SESSION['message'] = "Database Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SmartShop - Admin Login</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Custom CSS -->
  <link href="../assets/css/custom.css" rel="stylesheet">
</head>
<body class="bg-dark" style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;">

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
      
      <div class="mb-3">
        <?php displayMessage(); ?>
      </div>

      <div class="card card-custom border-0 shadow-2xl bg-white">
        <div class="card-body p-4 p-md-5">
          <div class="text-center mb-4">
            <div class="bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 60px; height: 60px;">
              <i class="fa fa-user-shield fs-3"></i>
            </div>
            <h3 class="fw-bold text-dark mb-1">Admin Panel</h3>
            <p class="text-muted small">Sign in to control dashboard products and orders</p>
          </div>

          <form action="login.php" method="POST">
            <div class="mb-3">
              <label class="form-label small fw-semibold text-muted">Admin Username</label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa fa-user"></i></span>
                <input type="text" name="username" required class="form-control form-control-custom border-start-0" placeholder="admin" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label small fw-semibold text-muted">Password</label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa fa-lock"></i></span>
                <input type="password" name="password" required class="form-control form-control-custom border-start-0" placeholder="••••••••">
              </div>
            </div>

            <button type="submit" name="admin_login_btn" class="btn btn-primary-grad w-100 py-2.5 text-uppercase fw-bold letter-spacing-1">Authorize Sign In</button>
          </form>

          <div class="text-center mt-4">
            <a href="../index.php" class="text-decoration-none small text-muted"><i class="fa fa-arrow-left me-1"></i> Back to Main Store</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
