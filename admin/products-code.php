<?php
require_once __DIR__ . '/../../config/dbcon.php';

// Secure Admin Middleware
if (!isset($_SESSION['admin_auth']) || $_SESSION['admin_auth'] !== true) {
    redirect('login.php', 'Access denied.');
}

/**
 * Slug Generator Helper
 */
if (!function_exists('generateSlug')) {
    function generateSlug($text) {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);
        return empty($text) ? 'n-a' : $text;
    }
}

// --- ADD PRODUCT ---
if (isset($_POST['add_product_btn'])) {
    $category_id = intval($_POST['category_id']);
    $name = validate_input($_POST['name']);
    $description = validate_input($_POST['description']);
    $original_price = floatval($_POST['original_price']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $slug = !empty($_POST['slug']) ? generateSlug($_POST['slug']) : generateSlug($name);
    
    $status = isset($_POST['status']) ? 1 : 0;
    $popular = isset($_POST['popular']) ? 1 : 0;

    $image = $_FILES['image']['name'];
    $img_ext = pathinfo($image, PATHINFO_EXTENSION);
    $filename = time() . '.' . $img_ext;

    if ($category_id <= 0 || empty($name) || $price < 0 || $quantity < 0) {
        redirect('products.php', 'Invalid inputs. Check name, category, prices, and stock.');
    }

    try {
        // Check slug duplicate
        $chk = $conn->prepare("SELECT id FROM products WHERE slug = :slug LIMIT 1");
        $chk->execute(['slug' => $slug]);
        if ($chk->rowCount() > 0) {
            redirect('products.php', 'Slug duplicate detected. Product slug must be unique.');
        }

        // Upload image file
        $upload_dir = '../../assets/images/';
        if (!empty($image)) {
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename);
        } else {
            $filename = "";
        }

        // Insert Product
        $stmt = $conn->prepare("
            INSERT INTO products (category_id, name, slug, description, original_price, price, quantity, image, status, popular) 
            VALUES (:category_id, :name, :slug, :description, :original_price, :price, :quantity, :image, :status, :popular)
        ");
        $res = $stmt->execute([
            'category_id' => $category_id,
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'original_price' => $original_price,
            'price' => $price,
            'quantity' => $quantity,
            'image' => $filename,
            'status' => $status,
            'popular' => $popular
        ]);

        if ($res) {
            redirect('products.php', 'Product added successfully!');
        } else {
            redirect('products.php', 'Failed to add product.');
        }

    } catch (PDOException $e) {
        redirect('products.php', 'DB Error: ' . $e->getMessage());
    }
}

// --- UPDATE PRODUCT ---
if (isset($_POST['update_product_btn'])) {
    $product_id = intval($_POST['product_id']);
    $category_id = intval($_POST['category_id']);
    $name = validate_input($_POST['name']);
    $description = validate_input($_POST['description']);
    $original_price = floatval($_POST['original_price']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $slug = !empty($_POST['slug']) ? generateSlug($_POST['slug']) : generateSlug($name);
    
    $status = isset($_POST['status']) ? 1 : 0;
    $popular = isset($_POST['popular']) ? 1 : 0;

    $old_image = validate_input($_POST['old_image']);
    $new_image = $_FILES['image']['name'];

    if ($product_id <= 0 || $category_id <= 0 || empty($name) || $price < 0 || $quantity < 0) {
        redirect('products.php?edit=' . $product_id, 'Mandatory fields cannot be empty.');
    }

    try {
        // Check slug uniqueness
        $chk = $conn->prepare("SELECT id FROM products WHERE slug = :slug AND id != :id LIMIT 1");
        $chk->execute(['slug' => $slug, 'id' => $product_id]);
        if ($chk->rowCount() > 0) {
            redirect('products.php?edit=' . $product_id, 'Duplicate slug detected.');
        }

        // Handle Image
        $filename = $old_image;
        if (!empty($new_image)) {
            $img_ext = pathinfo($new_image, PATHINFO_EXTENSION);
            $filename = time() . '.' . $img_ext;

            $upload_dir = '../../assets/images/';
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename);

            // Delete old file
            if (!empty($old_image) && file_exists($upload_dir . $old_image)) {
                unlink($upload_dir . $old_image);
            }
        }

        // Update statement
        $upd = $conn->prepare("
            UPDATE products 
            SET category_id = :category_id, name = :name, slug = :slug, description = :description, 
                original_price = :original_price, price = :price, quantity = :quantity, image = :image, 
                status = :status, popular = :popular 
            WHERE id = :id
        ");
        $res = $upd->execute([
            'category_id' => $category_id,
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'original_price' => $original_price,
            'price' => $price,
            'quantity' => $quantity,
            'image' => $filename,
            'status' => $status,
            'popular' => $popular,
            'id' => $product_id
        ]);

        if ($res) {
            redirect('products.php', 'Product updated successfully!');
        } else {
            redirect('products.php?edit=' . $product_id, 'Failed to update product.');
        }

    } catch (PDOException $e) {
        redirect('products.php?edit=' . $product_id, 'DB Error: ' . $e->getMessage());
    }
}

// --- DELETE PRODUCT ---
if (isset($_GET['delete'])) {
    $product_id = intval($_GET['delete']);

    try {
        $stmt = $conn->prepare("SELECT image FROM products WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $product_id]);
        $prod = $stmt->fetch();

        if ($prod) {
            $image_file = $prod['image'];
            $upload_dir = '../../assets/images/';

            $del = $conn->prepare("DELETE FROM products WHERE id = :id");
            $res = $del->execute(['id' => $product_id]);

            if ($res) {
                if (!empty($image_file) && file_exists($upload_dir . $image_file)) {
                    unlink($upload_dir . $image_file);
                }
                redirect('products.php', 'Product deleted successfully.');
            } else {
                redirect('products.php', 'Failed to delete product.');
            }
        } else {
            redirect('products.php', 'Product not found.');
        }

    } catch (PDOException $e) {
        redirect('products.php', 'DB Error: ' . $e->getMessage());
    }
}
?>
