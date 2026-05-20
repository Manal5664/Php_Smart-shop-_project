<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$username = "root";
$password = ""; // Default XAMPP password is empty
$database = "smartshop";

try {
    $conn = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}

/**
 * Redirect helper function with session flash message
 */
if (!function_exists('redirect')) {
    function redirect($url, $message = "") {
        if (!empty($message)) {
            $_SESSION['message'] = $message;
        }
        header("Location: " . $url);
        exit(0);
    }
}

/**
 * Display session alert message
 */
if (!function_exists('displayMessage')) {
    function displayMessage() {
        if (isset($_SESSION['message'])) {
            echo '<div class="alert alert-info alert-dismissible fade show shadow-sm border-0" role="alert" style="border-radius: 8px; font-weight: 500;">
                    <i class="fa fa-info-circle me-2"></i>' . htmlspecialchars($_SESSION['message']) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
            unset($_SESSION['message']);
        }
    }
}

/**
 * Clean user input to prevent XSS
 */
if (!function_exists('validate_input')) {
    function validate_input($data) {
        return htmlspecialchars(strip_tags(trim($data)));
    }
}

/**
 * Helper to display product image with premium SVG fallback
 */
if (!function_exists('getProductImage')) {
    function getProductImage($image, $name, $class = "img-fluid") {
        $path = "assets/images/" . $image;
        if (!empty($image) && file_exists(__DIR__ . "/../" . $path)) {
            return '<img src="' . $path . '" alt="' . htmlspecialchars($name) . '" class="' . $class . '">';
        }
        
        // Premium inline SVG gradients depending on product names
        $name_lower = strtolower($name);
        $gradient = "linear-gradient(135deg, #4f46e5, #06b6d4)";
        $icon = "fa-shopping-bag";
        
        if (strpos($name_lower, 'watch') !== false) {
            $gradient = "linear-gradient(135deg, #6366f1, #a855f7)";
            $icon = "fa-stopwatch";
        } elseif (strpos($name_lower, 'earbuds') !== false || strpos($name_lower, 'headphone') !== false) {
            $gradient = "linear-gradient(135deg, #06b6d4, #3b82f6)";
            $icon = "fa-headphones";
        } elseif (strpos($name_lower, 'jacket') !== false || strpos($name_lower, 'clothing') !== false) {
            $gradient = "linear-gradient(135deg, #f43f5e, #fb7185)";
            $icon = "fa-shirt";
        } elseif (strpos($name_lower, 'sneakers') !== false || strpos($name_lower, 'shoe') !== false) {
            $gradient = "linear-gradient(135deg, #10b981, #059669)";
            $icon = "fa-shoe-prints";
        } elseif (strpos($name_lower, 'coffee') !== false) {
            $gradient = "linear-gradient(135deg, #b45309, #d97706)";
            $icon = "fa-mug-hot";
        } elseif (strpos($name_lower, 'vacuum') !== false) {
            $gradient = "linear-gradient(135deg, #64748b, #475569)";
            $icon = "fa-robot";
        }
        
        return '<div class="d-flex align-items-center justify-content-center w-100 h-100 position-absolute top-0 start-0 text-white" style="background: ' . $gradient . ';">
                    <div class="text-center">
                        <i class="fa ' . $icon . ' fs-1 mb-2 opacity-75"></i>
                        <div class="small fw-semibold opacity-75 px-2">' . htmlspecialchars($name) . '</div>
                    </div>
                </div>';
    }
}

/**
 * Helper to display category image with premium SVG fallback
 */
if (!function_exists('getCategoryImage')) {
    function getCategoryImage($image, $name, $class = "img-fluid") {
        $path = "assets/images/" . $image;
        if (!empty($image) && file_exists(__DIR__ . "/../" . $path)) {
            return '<img src="' . $path . '" alt="' . htmlspecialchars($name) . '" class="' . $class . '" style="width: 100%; height: 100%; object-fit: cover;">';
        }
        
        $name_lower = strtolower($name);
        $gradient = "linear-gradient(135deg, #4f46e5, #06b6d4)";
        $icon = "fa-box";
        
        if (strpos($name_lower, 'elect') !== false) {
            $gradient = "linear-gradient(135deg, #6366f1, #3b82f6)";
            $icon = "fa-laptop";
        } elseif (strpos($name_lower, 'fash') !== false || strpos($name_lower, 'cloth') !== false) {
            $gradient = "linear-gradient(135deg, #ec4899, #f43f5e)";
            $icon = "fa-tshirt";
        } elseif (strpos($name_lower, 'appl') !== false || strpos($name_lower, 'home') !== false) {
            $gradient = "linear-gradient(135deg, #10b981, #06b6d4)";
            $icon = "fa-blender";
        }
        
        return '<div class="d-flex align-items-center justify-content-center w-100 h-100 text-white" style="background: ' . $gradient . '; min-height: 100px;">
                    <i class="fa ' . $icon . ' fs-3"></i>
                </div>';
    }
}
?>
