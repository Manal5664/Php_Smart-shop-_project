CREATE DATABASE IF NOT EXISTS `smartshop`;
USE `smartshop`;

-- Table structure for table `users`
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(191) NOT NULL,
  `email` VARCHAR(191) NOT NULL UNIQUE,
  `password` VARCHAR(191) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `address` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `admins`
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(191) NOT NULL UNIQUE,
  `email` VARCHAR(191) NOT NULL UNIQUE,
  `password` VARCHAR(191) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `categories`
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(191) NOT NULL,
  `slug` VARCHAR(191) NOT NULL UNIQUE,
  `description` TEXT NULL,
  `image` VARCHAR(191) NULL,
  `status` TINYINT DEFAULT 1 COMMENT '0=hidden, 1=visible',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `products`
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT NOT NULL,
  `name` VARCHAR(191) NOT NULL,
  `slug` VARCHAR(191) NOT NULL UNIQUE,
  `description` TEXT NULL,
  `original_price` DECIMAL(10,2) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `quantity` INT NOT NULL,
  `image` VARCHAR(191) NULL,
  `status` TINYINT DEFAULT 1 COMMENT '0=hidden, 1=visible',
  `popular` TINYINT DEFAULT 0 COMMENT '0=no, 1=yes',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `cart`
CREATE TABLE IF NOT EXISTS `cart` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `product_qty` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `orders`
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tracking_no` VARCHAR(191) NOT NULL UNIQUE,
  `user_id` INT NOT NULL,
  `name` VARCHAR(191) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `address` TEXT NOT NULL,
  `pincode` VARCHAR(30) NOT NULL,
  `total_price` DECIMAL(10,2) NOT NULL,
  `payment_mode` VARCHAR(191) NOT NULL,
  `payment_id` VARCHAR(191) NULL,
  `status` TINYINT DEFAULT 0 COMMENT '0=pending, 1=completed, 2=cancelled',
  `comments` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `order_items`
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `qty` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `payments`
CREATE TABLE IF NOT EXISTS `payments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `payment_mode` VARCHAR(191) NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `status` VARCHAR(100) NOT NULL,
  `transaction_id` VARCHAR(191) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Data --

-- Admins
INSERT INTO `admins` (`username`, `email`, `password`) VALUES
('admin', 'admin@smartshop.com', '$2y$10$AWnK2EJCCXG4NEqk0cvcueiXEEfeTj5RQTw9nt/wYFXxymk/GnsNe');

-- Categories
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `status`) VALUES
(1, 'Electronics', 'electronics', 'Latest gadgets, smart wearables, and audio accessories.', 'electronics.jpg', 1),
(2, 'Fashion', 'fashion', 'Trendy and comfortable clothing, footwear, and accessories.', 'fashion.jpg', 1),
(3, 'Home Appliances', 'home-appliances', 'Smart home devices and kitchen items to automate your life.', 'appliances.jpg', 1);

-- Products
INSERT INTO `products` (`category_id`, `name`, `slug`, `description`, `original_price`, `price`, `quantity`, `image`, `status`, `popular`) VALUES
(1, 'Smart Watch Active', 'smart-watch-active', 'A premium health and fitness smart watch with continuous heart rate monitoring and 7-day battery life.', 149.99, 99.99, 15, 'smartwatch.jpg', 1, 1),
(1, 'Wireless Noise-Cancelling Earbuds', 'wireless-earbuds', 'True wireless earbuds with active noise cancellation and high-fidelity sound quality.', 79.99, 49.99, 20, 'earbuds.jpg', 1, 1),
(2, 'Classic Leather Jacket', 'classic-leather-jacket', '100% genuine leather jacket featuring a sleek modern fit and premium zipper accents.', 199.99, 120.00, 8, 'leatherjacket.jpg', 1, 1),
(2, 'Men Sport Sneakers', 'men-sport-sneakers', 'Breathable and lightweight running sneakers with responsive cushioning.', 89.99, 65.00, 12, 'sneakers.jpg', 1, 0),
(3, 'Programmable Drip Coffee Maker', 'coffee-maker', '12-cup programmable coffee brewer with strength control and a thermal carafe.', 129.99, 89.99, 10, 'coffeemaker.jpg', 1, 0),
(3, 'Robotic Vacuum Cleaner', 'robotic-vacuum-cleaner', 'Smart robot vacuum with laser mapping, intense suction, and automated self-empty bin.', 349.99, 249.99, 5, 'robotvacuum.jpg', 1, 1);
