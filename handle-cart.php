<?php
require_once 'config/dbcon.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 400, 'message' => 'Invalid Request Method']);
    exit;
}

$action = isset($_POST['action']) ? validate_input($_POST['action']) : '';
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$product_qty = isset($_POST['product_qty']) ? intval($_POST['product_qty']) : 1;

if ($product_id <= 0) {
    echo json_encode(['status' => 400, 'message' => 'Invalid Product ID']);
    exit;
}

try {
    // Verify product exists and check stock
    $prod_stmt = $conn->prepare("SELECT * FROM products WHERE id = :id AND status = 1 LIMIT 1");
    $prod_stmt->execute(['id' => $product_id]);
    $product = $prod_stmt->fetch();

    if (!$product) {
        echo json_encode(['status' => 404, 'message' => 'Product not found.']);
        exit;
    }

    $stock = intval($product['quantity']);

    // --- LOGGED IN USER (DATABASE CART) ---
    if (isset($_SESSION['auth'])) {
        $user_id = $_SESSION['auth_user']['id'];

        if ($action === 'add') {
            // Check if product already exists in database cart
            $chk_stmt = $conn->prepare("SELECT id, product_qty FROM cart WHERE user_id = :user_id AND product_id = :product_id LIMIT 1");
            $chk_stmt->execute(['user_id' => $user_id, 'product_id' => $product_id]);
            $cart_item = $chk_stmt->fetch();

            if ($cart_item) {
                $new_qty = $cart_item['product_qty'] + $product_qty;
                if ($new_qty > $stock) {
                    echo json_encode(['status' => 400, 'message' => 'Only ' . $stock . ' items in stock. Cannot add more.']);
                    exit;
                }
                
                $upd_stmt = $conn->prepare("UPDATE cart SET product_qty = :qty WHERE id = :id");
                $upd_stmt->execute(['qty' => $new_qty, 'id' => $cart_item['id']]);
                echo json_encode(['status' => 200, 'message' => 'Cart updated successfully.']);
                exit;
            } else {
                if ($product_qty > $stock) {
                    echo json_encode(['status' => 400, 'message' => 'Only ' . $stock . ' items in stock.']);
                    exit;
                }

                $ins_stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, product_qty) VALUES (:user_id, :product_id, :qty)");
                $ins_stmt->execute(['user_id' => $user_id, 'product_id' => $product_id, 'qty' => $product_qty]);
                echo json_encode(['status' => 200, 'message' => 'Product added to cart successfully.']);
                exit;
            }
        } elseif ($action === 'update') {
            if ($product_qty > $stock) {
                echo json_encode(['status' => 400, 'message' => 'Only ' . $stock . ' items in stock. Cannot update.']);
                exit;
            }

            $upd_stmt = $conn->prepare("UPDATE cart SET product_qty = :qty WHERE user_id = :user_id AND product_id = :product_id");
            $upd_stmt->execute(['qty' => $product_qty, 'user_id' => $user_id, 'product_id' => $product_id]);
            echo json_encode(['status' => 200, 'message' => 'Cart updated.']);
            exit;
        } elseif ($action === 'delete') {
            $del_stmt = $conn->prepare("DELETE FROM cart WHERE user_id = :user_id AND product_id = :product_id");
            $del_stmt->execute(['user_id' => $user_id, 'product_id' => $product_id]);
            echo json_encode(['status' => 200, 'message' => 'Item removed from cart.']);
            exit;
        }
    } 
    // --- GUEST USER (SESSION CART) ---
    else {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if ($action === 'add') {
            if (isset($_SESSION['cart'][$product_id])) {
                $new_qty = $_SESSION['cart'][$product_id]['qty'] + $product_qty;
                if ($new_qty > $stock) {
                    echo json_encode(['status' => 400, 'message' => 'Only ' . $stock . ' items in stock. Cannot add more.']);
                    exit;
                }
                $_SESSION['cart'][$product_id]['qty'] = $new_qty;
                echo json_encode(['status' => 200, 'message' => 'Cart updated successfully.']);
                exit;
            } else {
                if ($product_qty > $stock) {
                    echo json_encode(['status' => 400, 'message' => 'Only ' . $stock . ' items in stock.']);
                    exit;
                }
                $_SESSION['cart'][$product_id] = [
                    'qty' => $product_qty
                ];
                echo json_encode(['status' => 200, 'message' => 'Product added to cart successfully.']);
                exit;
            }
        } elseif ($action === 'update') {
            if ($product_qty > $stock) {
                echo json_encode(['status' => 400, 'message' => 'Only ' . $stock . ' items in stock. Cannot update.']);
                exit;
            }
            $_SESSION['cart'][$product_id]['qty'] = $product_qty;
            echo json_encode(['status' => 200, 'message' => 'Cart updated.']);
            exit;
        } elseif ($action === 'delete') {
            if (isset($_SESSION['cart'][$product_id])) {
                unset($_SESSION['cart'][$product_id]);
            }
            echo json_encode(['status' => 200, 'message' => 'Item removed from cart.']);
            exit;
        }
    }

    echo json_encode(['status' => 400, 'message' => 'Action not recognized.']);
} catch (PDOException $e) {
    echo json_encode(['status' => 500, 'message' => 'Database error occurred: ' . $e->getMessage()]);
}
?>
