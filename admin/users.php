<?php
$page_title = "Manage Users";
require_once 'includes/header.php';

// --- DELETE CUSTOMER LOGIC ---
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    try {
        $del = $conn->prepare("DELETE FROM users WHERE id = :id");
        $res = $del->execute(['id' => $user_id]);
        if ($res) {
            $_SESSION['message'] = "Customer account deleted successfully.";
        } else {
            $_SESSION['message'] = "Failed to delete customer account.";
        }
    } catch (PDOException $e) {
        $_SESSION['message'] = "Database Error: " . $e->getMessage();
    }
    redirect('users.php');
}

// --- PROMOTE TO ADMIN LOGIC ---
if (isset($_GET['promote'])) {
    $user_id = intval($_GET['promote']);
    try {
        // Fetch user info
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $user_id]);
        $user = $stmt->fetch();

        if ($user) {
            $email = $user['email'];
            $password = $user['password']; // Copying the hashed password directly
            
            // Generate clean username from email prefix
            $parts = explode('@', $email);
            $username = preg_replace('/[^a-zA-Z0-9]/', '', $parts[0]);

            // Check if already an admin
            $chk = $conn->prepare("SELECT id FROM admins WHERE email = :email LIMIT 1");
            $chk->execute(['email' => $email]);
            
            if ($chk->rowCount() > 0) {
                $_SESSION['message'] = "This customer is already registered as an Administrator.";
            } else {
                // Insert into admins
                $ins = $conn->prepare("INSERT INTO admins (username, email, password) VALUES (:username, :email, :password)");
                $res = $ins->execute([
                    'username' => $username,
                    'email' => $email,
                    'password' => $password
                ]);

                if ($res) {
                    $_SESSION['message'] = "Customer promoted to Admin! Username is: '" . $username . "'";
                } else {
                    $_SESSION['message'] = "Failed to promote customer.";
                }
            }
        } else {
            $_SESSION['message'] = "Customer account not found.";
        }
    } catch (PDOException $e) {
        $_SESSION['message'] = "Database Error: " . $e->getMessage();
    }
    redirect('users.php');
}

// --- FETCH CLIENTS LIST ---
try {
    $users = $conn->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
    
    // Fetch admins list to show who is an admin
    $admins_stmt = $conn->query("SELECT email FROM admins");
    $admin_emails = $admins_stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
} catch (PDOException $e) {
    die("Database Connection Error: " . $e->getMessage());
}
?>

<div class="row g-4 animate-fade-in">
  <div class="col-12">
    <div class="card card-custom border-0 shadow-sm">
      <div class="card-header card-header-custom bg-white">
        <h5 class="fw-bold text-dark mb-0"><i class="fa fa-users-cog text-primary me-2"></i>Customers Registry</h5>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead class="table-light small text-uppercase">
              <tr>
                <th class="ps-4">ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Joined Date</th>
                <th>Role Status</th>
                <th class="pe-4 text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($users)): ?>
                <?php foreach ($users as $usr): ?>
                  <?php 
                  $is_user_admin = in_array($usr['email'], $admin_emails);
                  ?>
                  <tr>
                    <td class="text-muted small ps-4">#<?= $usr['id']; ?></td>
                    <td class="fw-semibold text-dark"><?= htmlspecialchars($usr['name']); ?></td>
                    <td><?= htmlspecialchars($usr['email']); ?></td>
                    <td><?= htmlspecialchars($usr['phone']); ?></td>
                    <td class="text-muted small"><?= date('d M Y', strtotime($usr['created_at'])); ?></td>
                    <td>
                      <?php if ($is_user_admin): ?>
                        <span class="badge bg-purple-subtle text-purple border border-purple" style="color: #6d28d9;">Customer & Admin</span>
                      <?php else: ?>
                        <span class="badge bg-light text-muted border">Customer Only</span>
                      <?php endif; ?>
                    </td>
                    <td class="pe-4 text-end">
                      <?php if (!$is_user_admin): ?>
                        <a href="users.php?promote=<?= $usr['id']; ?>" 
                           onclick="return confirm('Promote this customer to Administrator? They will be able to log in to this panel using their email prefix and password.');" 
                           class="btn btn-sm btn-outline-purple py-1 px-2.5 rounded-3 me-1" style="color: #6d28d9; border-color: #6d28d9;" title="Promote to Admin">
                          <i class="fa fa-user-shield"></i> Promote
                        </a>
                      <?php endif; ?>
                      <a href="users.php?delete=<?= $usr['id']; ?>" 
                         onclick="return confirm('Are you sure you want to delete this customer account? This will delete their order history and cart items.');" 
                         class="btn btn-sm btn-outline-danger py-1 px-2.5 rounded-3" title="Delete Account">
                        <i class="fa fa-trash-alt"></i>
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="7" class="text-center py-4 text-muted">No registered customer accounts found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
