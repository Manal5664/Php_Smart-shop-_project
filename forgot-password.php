<?php
$page_title = "Forgot Password";
require_once 'includes/header.php';

if (isset($_POST['reset_request_btn'])) {
    $email = validate_input($_POST['email']);
    if (empty($email)) {
        $_SESSION['message'] = "Please enter your email address.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "Please enter a valid email address.";
    } else {
        // Mock message for password reset request
        $_SESSION['message'] = "If this email is registered, a password reset link has been sent to it.";
    }
    // Refresh to show session message
    redirect('forgot-password.php');
}
?>

<div class="py-5" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); min-height: 80vh; display: flex; align-items: center;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5 col-lg-4">
        <div class="card card-custom border-0 shadow-lg animate-fade-in">
          <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
              <h2 class="fw-bold text-dark mb-1">Reset Password</h2>
              <p class="text-muted small">Enter your email and we'll send you recovery details</p>
            </div>
            
            <form action="forgot-password.php" method="POST">
              <div class="mb-4">
                <label class="form-label small fw-semibold text-muted">Email Address</label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa fa-envelope"></i></span>
                  <input type="email" name="email" required class="form-control form-control-custom border-start-0" placeholder="john@example.com">
                </div>
              </div>
              
              <button type="submit" name="reset_request_btn" class="btn btn-primary-grad w-100 py-2.5 text-uppercase fw-bold letter-spacing-1">Send Recovery Link</button>
            </form>
            
            <div class="text-center mt-4">
              <p class="small text-muted mb-0">Remembered credentials? <a href="login.php" class="text-primary fw-semibold text-decoration-none">Sign In</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
