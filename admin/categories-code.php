<?php
require_once __DIR__ . '/../../config/dbcon.php';

// Secure Admin Middleware
if (!isset($_SESSION['admin_auth']) || $_SESSION['admin_auth'] !== true) {
    redirect('login.php', 'Access denied.');
}

/**
 * Slug Generator Helper
 */
function generateSlug($text) {
    // replace non letter or digits by -
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    // transliterate
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    // remove unwanted characters
    $text = preg_replace('~[^-\w]+~', '', $text);
    // trim
    $text = trim($text, '-');
    // remove duplicate -
    $text = preg_replace('~-+~', '-', $text);
    // lowercase
    $text = strtolower($text);

    if (empty($text)) {
        return 'n-a';
    }
    return $text;
}

// --- ADD CATEGORY ---
if (isset($_POST['add_category_btn'])) {
    $name = validate_input($_POST['name']);
    $description = validate_input($_POST['description']);
    $slug = !empty($_POST['slug']) ? generateSlug($_POST['slug']) : generateSlug($name);
    $status = isset($_POST['status']) ? 1 : 0;

    $image = $_FILES['image']['name'];
    $img_ext = pathinfo($image, PATHINFO_EXTENSION);
    $filename = time() . '.' . $img_ext;

    if (empty($name)) {
        redirect('categories.php', 'Category name is required.');
    }

    try {
        // Check slug duplicate
        $chk = $conn->prepare("SELECT id FROM categories WHERE slug = :slug LIMIT 1");
        $chk->execute(['slug' => $slug]);
        if ($chk->rowCount() > 0) {
            redirect('categories.php', 'Slug must be unique. Category or slug duplicate detected.');
        }

        // Handle Image upload
        $upload_dir = '../../assets/images/';
        if (!empty($image)) {
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename);
        } else {
            $filename = "";
        }

        // Insert
        $stmt = $conn->prepare("
            INSERT INTO categories (name, slug, description, image, status) 
            VALUES (:name, :slug, :description, :image, :status)
        ");
        $status_ins = $stmt->execute([
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'image' => $filename,
            'status' => $status
        ]);

        if ($status_ins) {
            redirect('categories.php', 'Category created successfully!');
        } else {
            redirect('categories.php', 'Failed to create category.');
        }
    } catch (PDOException $e) {
        redirect('categories.php', 'DB Error: ' . $e->getMessage());
    }
}

// --- UPDATE CATEGORY ---
if (isset($_POST['update_category_btn'])) {
    $category_id = intval($_POST['category_id']);
    $name = validate_input($_POST['name']);
    $description = validate_input($_POST['description']);
    $slug = !empty($_POST['slug']) ? generateSlug($_POST['slug']) : generateSlug($name);
    $status = isset($_POST['status']) ? 1 : 0;
    
    $old_image = validate_input($_POST['old_image']);
    $new_image = $_FILES['image']['name'];

    if (empty($name)) {
        redirect('categories.php', 'Category name is required.');
    }

    try {
        // Check if slug exists in another category
        $chk = $conn->prepare("SELECT id FROM categories WHERE slug = :slug AND id != :id LIMIT 1");
        $chk->execute(['slug' => $slug, 'id' => $category_id]);
        if ($chk->rowCount() > 0) {
            redirect('categories.php?edit=' . $category_id, 'Slug must be unique. Duplicate slug detected.');
        }

        // Handle Image
        $filename = $old_image;
        if (!empty($new_image)) {
            $img_ext = pathinfo($new_image, PATHINFO_EXTENSION);
            $filename = time() . '.' . $img_ext;
            
            $upload_dir = '../../assets/images/';
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename);
            
            // Delete old physical image if exists
            if (!empty($old_image) && file_exists($upload_dir . $old_image)) {
                unlink($upload_dir . $old_image);
            }
        }

        // Update
        $upd = $conn->prepare("
            UPDATE categories 
            SET name = :name, slug = :slug, description = :description, image = :image, status = :status 
            WHERE id = :id
        ");
        
        $status_upd = $upd->execute([
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'image' => $filename,
            'status' => $status,
            'id' => $category_id
        ]);

        if ($status_upd) {
            redirect('categories.php', 'Category updated successfully!');
        } else {
            redirect('categories.php?edit=' . $category_id, 'Failed to update category.');
        }
    } catch (PDOException $e) {
        redirect('categories.php?edit=' . $category_id, 'DB Error: ' . $e->getMessage());
    }
}

// --- DELETE CATEGORY ---
if (isset($_GET['delete'])) {
    $category_id = intval($_GET['delete']);

    try {
        // Retrieve image filename to delete file
        $stmt = $conn->prepare("SELECT image FROM categories WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $category_id]);
        $cat = $stmt->fetch();

        if ($cat) {
            $image_file = $cat['image'];
            $upload_dir = '../../assets/images/';

            // Delete record
            $del = $conn->prepare("DELETE FROM categories WHERE id = :id");
            $status_del = $del->execute(['id' => $category_id]);

            if ($status_del) {
                // Delete physical image file
                if (!empty($image_file) && file_exists($upload_dir . $image_file)) {
                    unlink($upload_dir . $image_file);
                }
                redirect('categories.php', 'Category deleted successfully.');
            } else {
                redirect('categories.php', 'Failed to delete category.');
            }
        } else {
            redirect('categories.php', 'Category not found.');
        }
    } catch (PDOException $e) {
        redirect('categories.php', 'DB Error: ' . $e->getMessage());
    }
}
?>
