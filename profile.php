<?php
$page_title = "My Profile";
require_once 'includes/header.php';

// Force authentication
if (!isset($_SESSION['auth'])) {
    redirect('login.php', 'Please log in to view your profile.');
}

$userId = $_SESSION['auth_user']['id'];

// Profile Update logic
if (isset($_POST['update_profile_btn'])) {
    $name = validate_input($_POST['name']);
    $phone = validate_input($_POST['phone']);
    $address = validate_input($_POST['address']);

    if (empty($name) || empty($phone) || empty($address)) {
        $_SESSION['message'] = "All contact and address details are required.";
    } else {
        try {
            $stmt = $conn->prepare("UPDATE users SET name = :name, phone = :phone, address = :address WHERE id = :id");
            $res = $stmt->execute([
                'name' => $name,
                'phone' => $phone,
                'address' => $address,
                'id' => $userId
            ]);

            if ($res) {
                // Update active session metadata
                $_SESSION['auth_user']['name'] = $name;
                $_SESSION['auth_user']['phone'] = $phone;
                $_SESSION['message'] = "Profile information updated successfully!";
            } else {
                $_SESSION['message'] = "Failed to update profile information.";
            }
        } catch (PDOException $e) {
            $_SESSION['message'] = "Error updating profile: " . $e->getMessage();
        }
    }
    redirect('profile.php');
}

// Password Modification logic
if (isset($_POST['update_password_btn'])) {
    $current_pass = $_POST['current_pass'];
    $new_pass = $_POST['new_pass'];
    $cnew_pass = $_POST['cnew_pass'];

    if (empty($current_pass) || empty($new_pass) || empty($cnew_pass)) {
        $_SESSION['message'] = "Please fill in all password fields.";
    } elseif ($new_pass !== $cnew_pass) {
        $_SESSION['message'] = "New password and confirmation do not match.";
    } elseif (strlen($new_pass) < 6) {
        $_SESSION['message'] = "New password must be at least 6 characters long.";
    } else {
        try {
            // Retrieve current password hash
            $chk = $conn->prepare("SELECT password FROM users WHERE id = :id LIMIT 1");
            $chk->execute(['id' => $userId]);
            $user = $chk->fetch();

            if ($user && password_verify($current_pass, $user['password'])) {
                $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
                $upd = $conn->prepare("UPDATE users SET password = :password WHERE id = :id");
                $status = $upd->execute(['password' => $new_hash, 'id' => $userId]);

                if ($status) {
                    $_SESSION['message'] = "Password changed successfully!";
                } else {
                    $_SESSION['message'] = "Failed to change password. Try again.";
                }
            } else {
                $_SESSION['message'] = "The current password you entered is incorrect.";
            }
        } catch (PDOException $e) {
            $_SESSION['message'] = "Database Error: " . $e->getMessage();
        }
    }
    redirect('profile.php');
}

try {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
    $stmt->execute(['id' => $userId]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    die("Database Connection Error: " . $e->getMessage());
}
?>

<div class="py-5 bg-light">
  <div class="container animate-fade-in">
    <div class="row justify-content-center g-4">
      
      <!-- Profile Details Form (col-md-6) -->
      <div class="col-md-6 col-lg-7">
        <div class="card card-custom border-0 shadow-sm">
          <div class="card-header card-header-custom bg-white">
            <h4 class="fw-bold text-dark mb-0"><i class="fa fa-user me-2 text-primary"></i>Account Information</h4>
          </div>
          <div class="card-body p-4">
            <form action="profile.php" method="POST">
              <div class="mb-3">
                <label class="form-label small fw-semibold text-muted">Email Address (Cannot change)</label>
                <input type="email" readonly class="form-control form-control-custom bg-light text-muted" value="<?= htmlspecialchars($user['email']); ?>">
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold text-muted">Full Name</label>
                <input type="text" name="name" required class="form-control form-control-custom" value="<?= htmlspecialchars($user['name']); ?>">
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold text-muted">Phone Number</label>
                <input type="text" name="phone" required class="form-control form-control-custom" value="<?= htmlspecialchars($user['phone']); ?>">
              </div>
              <div class="mb-4">
                <label class="form-label small fw-semibold text-muted">Default Shipping Address</label>
                <textarea name="address" required rows="3" class="form-control form-control-custom"><?= htmlspecialchars($user['address']); ?></textarea>
              </div>
              <button type="submit" name="update_profile_btn" class="btn btn-primary-grad px-4 py-2">Update Information</button>
            </form>
          </div>
        </div>
      </div>

      <!-- Password Modification Form (col-md-5) -->
      <div class="col-md-6 col-lg-5">
        <div class="card card-custom border-0 shadow-sm">
          <div class="card-header card-header-custom bg-white">
            <h4 class="fw-bold text-dark mb-0"><i class="fa fa-lock me-2 text-primary"></i>Security settings</h4>
          </div>
          <div class="card-body p-4">
            <form action="profile.php" method="POST">
              <div class="mb-3">
                <label class="form-label small fw-semibold text-muted">Current Password</label>
                <input type="password" name="current_pass" required class="form-control form-control-custom" placeholder="••••••••">
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold text-muted">New Password</label>
                <input type="password" name="new_pass" required class="form-control form-control-custom" placeholder="••••••••">
              </div>
              <div class="mb-4">
                <label class="form-label small fw-semibold text-muted">Confirm New Password</label>
                <input type="password" name="cnew_pass" required class="form-control form-control-custom" placeholder="••••••••">
              </div>
              <button type="submit" name="update_password_btn" class="btn btn-primary-grad px-4 py-2">Change Password</button>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
