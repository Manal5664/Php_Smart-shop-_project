<?php
// Ensure database connection is loaded first
require_once __DIR__ . '/../config/dbcon.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . " | SmartShop" : "SmartShop - Premium PHP eCommerce Website"; ?></title>
  <meta name="description" content="Discover premium electronics, trendy fashion, and advanced home appliances at SmartShop. Seamless user experience and secure payments.">
  
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico" error-default>
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- FontAwesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- Custom Styles -->
  <link href="assets/css/custom.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="py-4">
  <div class="container">
    <?php displayMessage(); ?>
  </div>
</div>
