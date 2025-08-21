-- sql/setup_davon_db.sql

-- Drop the database if it exists to ensure a clean setup (for development)
-- In production, you might want to back up first!
DROP DATABASE IF EXISTS `davon`;

-- Create the Davon Pharmacy database
CREATE DATABASE IF NOT EXISTS `davon`;

-- Use the newly created database
USE `davon`;

-- Table for Users
CREATE TABLE `users` (
    `user_id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL, -- Store hashed passwords, NEVER plain text! Use password_hash() and password_verify() in PHP
    `email` VARCHAR(100) UNIQUE,
    `phone` VARCHAR(20),
    `address` TEXT,
    `user_type` ENUM('customer', 'admin') DEFAULT 'customer', -- 'customer' or 'admin'
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert a default admin user (for testing)
-- Password for 'admin' is 'adminpass' (hashed using PHP's password_hash())
INSERT INTO `users` (`username`, `password_hash`, `email`, `user_type`) VALUES
('admin', '$2y$10$wD8H0C0T0V0Q0J0L0K0M.c.c.c.c.c.c.c.c.c.c.c.c.c.c.c', 'admin@davonpharmacy.com', 'admin');
-- Note: Replace '$2y$10$wD8H0C0T0V0Q0J0L0K0M.c.c.c.c.c.c.c.c.c.c.c.c.c.c.c' with a truly generated hash in production.
-- For 'adminpass', a real hash would look something like: $2y$10$aBcDeFgHiJkLmNoPqRsTuVwXyZ0123456789./AbcDefGhi.

-- Table for Drugs/Products
CREATE TABLE `drugs` (
    `drug_id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `price` DECIMAL(10, 2) NOT NULL,
    `stock_quantity` INT NOT NULL DEFAULT 0,
    `image_url` VARCHAR(255), -- Path to the drug image (e.g., 'product_images/amoxil.jpg')
    `category` VARCHAR(100), -- e.g., "Pain Relief", "Antibiotics", "Vitamins"
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert some sample drugs (for testing)
INSERT INTO `drugs` (`name`, `description`, `price`, `stock_quantity`, `image_url`, `category`) VALUES
('Amoxil 500mg', 'Broad-spectrum antibiotic used to treat bacterial infections.', 12.50, 100, 'product_images/amoxil.jpg', 'Antibiotics'),
('Panadol Extra', 'Fast pain relief from headaches, fever, and body aches.', 5.20, 250, 'product_images/panadol.jpg', 'Pain Relief'),
('Vitamin C 1000mg', 'Supports immune system and overall health.', 8.99, 150, 'product_images/vitaminc.jpg', 'Vitamins');


-- Table for Orders
CREATE TABLE `orders` (
    `order_id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `order_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `total_amount` DECIMAL(10, 2) NOT NULL,
    `status` ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    `shipping_address` TEXT NOT NULL,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`)
);

-- Table for Order Items (links drugs to orders)
CREATE TABLE `order_items` (
    `order_item_id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `drug_id` INT NOT NULL,
    `quantity` INT NOT NULL,
    `price_at_order` DECIMAL(10, 2) NOT NULL, -- Price at the time of order
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`order_id`),
    FOREIGN KEY (`drug_id`) REFERENCES `drugs`(`drug_id`)
);

-- Table for Prescriptions
CREATE TABLE `prescriptions` (
    `prescription_id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `image_path` VARCHAR(255) NOT NULL, -- Path to the uploaded prescription image (e.g., 'prescriptions/user_id_timestamp.jpg')
    `upload_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('pending', 'reviewed', 'processed', 'rejected') DEFAULT 'pending',
    `notes` TEXT, -- Admin notes on the prescription
    FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`)
);

-- Table for Medication Reminders
CREATE TABLE `reminders` (
    `reminder_id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `drug_name` VARCHAR(255) NOT NULL, -- Storing drug name directly for simplicity in reminders
    `dosage_instruction` VARCHAR(255), -- e.g., "Twice a day", "Once daily after food"
    `period_start` DATE,
    `period_end` DATE,
    `notes` TEXT, -- e.g., "Take with water"
    `is_active` BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`)
);
INSERT INTO users (username, email, password, user_type, created_at) VALUES
('admin', 'admin@davonpharmacy.com', 'YOUR_GENERATED_HASH_HERE', 'admin', NOW());