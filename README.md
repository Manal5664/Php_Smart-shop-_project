# SmartShop – PHP eCommerce Web Application

SmartShop is a complete, modern, and responsive eCommerce web application built using Core PHP, PDO (MySQL), HTML5, CSS3, JavaScript, and Bootstrap 5. 

The application features premium glassmorphic styling, an AJAX-powered hybrid shopping cart, secure password hashing, administrative controls, and database transaction rollbacks for order processing.

---

## 🚀 Key Features

### 🛒 Frontend & Shopping Experience
* **Dynamic Homepage**: Features interactive hero banners, smart categories, and trending/popular products.
* **Smart Catalog**: Search products by keyword and filter by category dynamically.
* **Product View**: Zoom details, quantity selectors, stock checkers, and dynamic cart syncing.
* **Hybrid Cart**: Syncs items to browser sessions for guests and databases for logged-in accounts.
* **Safe Checkout**: Multi-step checkout with user profile pre-filling and Cash on Delivery (COD) payment flow.
* **User Dashboard**: Order histories, live tracking states, billing details, and security/password updates.

### 🛡️ Security & Architecture
* **Prepared SQL Statements**: Standardized using PDO to fully prevent SQL injection attacks.
* **Password Encryption**: Employs industry-standard PHP `bcrypt` hashing for user and admin passwords.
* **Database Transactions**: Ensures atomicity (using PDO `beginTransaction` / `commit` / `rollBack`) to prevent stock conflicts.
* **Form Validation**: Strict backend data filtering and input sanitization.
* **Asset Fallbacks**: Embedded custom SVG vector fallbacks to prevent broken product images.

### 💼 Admin Panel
* **Real-time Analytics**: High-level statistical cards for earnings, product inventory counts, total orders, and active users.
* **Categories CRUD**: Sidebar editor to create, view, edit, or delete categories (with automatic URL slug generator and file uploaders).
* **Products CRUD**: Comprehensive form to adjust prices, original MSRP values, quantities, visibility, and trending banners.
* **Orders Management**: Status editor (Pending, Completed, Cancelled) and remarks generator.
* **User Management**: View user registrations and promote customers directly to admins with one click.

---

## 📁 Project Architecture & Directory Structure

```text
📁 php-project/
├── 📁 admin/                         # Admin Portal
│   ├── 📁 includes/                  # Admin Layout components
│   │   ├── header.php
│   │   ├── footer.php
│   │   └── sidebar.php
│   ├── index.php                     # Dashboard & Statistics
│   ├── login.php                     # Admin login page
│   ├── logout.php                    # Admin session destroy
│   ├── categories.php                # Category Management (CRUD UI)
│   ├── categories-code.php           # Category processing controller
│   ├── products.php                  # Product Management (CRUD UI)
│   ├── products-code.php             # Product processing controller
│   ├── orders.php                    # Order Management (Invoice & Statuses)
│   └── users.php                     # User Management & promotion
├── 📁 assets/                        # Static Assets
│   ├── 📁 css/
│   │   ├── custom.css                # Custom Frontend CSS
│   │   └── admin.css                 # Custom Admin CSS
│   ├── 📁 js/
│   │   └── custom.js                 # Cart AJAX operations
│   └── 📁 images/                    # Product uploads
├── 📁 config/                        # Configurations
│   └── dbcon.php                     # PDO Connection & general helper functions
├── 📁 database/                      # SQL Database Definitions
│   └── db.sql                        # Schema definition & seed values
├── 📁 includes/                      # Reusable Frontend Components
│   ├── header.php
│   ├── footer.php
│   └── navbar.php
├── index.php                         # Homepage
├── products.php                      # Product catalog (Filter & Search)
├── product-view.php                  # Product detail overview page
├── cart.php                          # Customer shopping cart list
├── checkout.php                      # Billing details & COD transaction
├── profile.php                       # User profile updates
├── my-orders.php                     # Customer purchase history list
├── view-order.php                    # Customer order invoice/receipt
├── register.php                      # User Registration
├── login.php                         # User Login
├── logout.php                        # User logout handler
├── forgot-password.php               # User password recovery mockup
└── README.md                         # Documentation
```

---

## 🗄️ Database Schema Details

The application runs on a relational database structured around **MySQL 8.0+** with strict foreign key constraints:

```mermaid
erDiagram
    users ||--o{ cart : contains
    users ||--o{ orders : places
    categories ||--o{ products : classifies
    products ||--o{ cart : holds
    products ||--o{ order_items : references
    orders ||--o{ order_items : details
    orders ||--|| payments : charges

    users {
        int id PK
        string name
        string email
        string phone
        string password
        string address
        timestamp created_at
    }

    admins {
        int id PK
        string username
        string email
        string password
        timestamp created_at
    }

    categories {
        int id PK
        string name
        string slug
        text description
        string image
        int status
        timestamp created_at
    }

    products {
        int id PK
        int category_id FK
        string name
        string slug
        text description
        decimal original_price
        decimal price
        int quantity
        string image
        int status
        int popular
        timestamp created_at
    }

    cart {
        int id PK
        int user_id FK
        int product_id FK
        int product_qty
        timestamp created_at
    }

    orders {
        int id PK
        string tracking_no
        int user_id FK
        string name
        string email
        string phone
        text address
        string pincode
        decimal total_price
        string payment_mode
        int status
        text comments
        timestamp created_at
    }

    order_items {
        int id PK
        int order_id FK
        int product_id FK
        decimal price
        int qty
        timestamp created_at
    }

    payments {
        int id PK
        int order_id FK
        string payment_mode
        decimal amount
        string status
        timestamp created_at
    }
```

---

## 🛠️ Installation & Setup Instructions

To deploy and run the project locally on your machine, follow these steps:

### 1. Prerequisites
Ensure you have a local PHP web server with MySQL running (such as **XAMPP**, **WampServer**, or **Laragon**).

### 2. Clone/Copy the Code
Place the project directory inside the web server's root folder:
* **XAMPP**: `C:\xampp\htdocs\php-project`
* **WampServer**: `C:\wamp64\www\php-project`

### 3. Setup the Database
1. Open your web browser and go to `http://localhost/phpmyadmin/`.
2. Create a new database named **`smartshop_db`**.
3. Click the database name, go to the **Import** tab, choose the file **`database/db.sql`** from the project directory, and click **Go**.

### 4. Verify Configuration
Ensure the connection parameters inside [dbcon.php](file:///z:/Lectures/semester%202/php%20project/config/dbcon.php) match your local environment credentials:
```php
$host = "localhost";
$db = "smartshop_db";
$username = "root";  // Default local user
$password = "";      // Default empty password
```

### 5. Access the Web Application
Open your web browser and navigate to:
* **Storefront**: `http://localhost/php-project/index.php`
* **Admin Portal**: `http://localhost/php-project/admin/login.php`

---

## 🔑 Default Login Credentials (Seed Data)

Use the following pre-configured credentials to login and explore the site:

### 👤 Customer Login (Frontend)
* **Email**: `user@smartshop.com`
* **Password**: `123456`

### 💼 Administrator Login (Admin Panel)
* **Username**: `admin`
* **Password**: `admin123`

*(Note: You can also register a new customer account, and then log into the admin panel to promote that customer to an administrator.)*
