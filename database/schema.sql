-- Textile Haven - Women's Clothing Store Database Schema
-- Simplified structure for women's clothing e-commerce

-- Create database
CREATE DATABASE IF NOT EXISTS textile_haven;
USE textile_haven;

-- Users table (simplified)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    is_admin BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table (women's clothing)
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cart table
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Insert sample admin user (password: admin123)
INSERT INTO users (username, email, password, is_admin) VALUES 
('admin', 'admin@textilehaven.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', TRUE);

-- Insert sample women's clothing products
INSERT INTO products (name, description, price, stock, image) VALUES
('Floral Summer Dress', 'Beautiful floral print dress perfect for summer occasions. Made from lightweight, breathable fabric with a flattering fit.', 49.99, 25, 'assets/images/floral-dress.jpg'),
('Classic White Blouse', 'Elegant white blouse with a modern cut. Perfect for office wear or casual outings. Made from premium cotton blend.', 29.99, 40, 'assets/images/white-blouse.jpg'),
('High-Waist Skinny Jeans', 'Trendy high-waist skinny jeans in dark wash denim. Comfortable stretch fabric with a flattering fit.', 39.99, 30, 'assets/images/skinny-jeans.jpg'),
('Silk Evening Dress', 'Luxurious silk evening dress in deep navy. Perfect for formal events and special occasions.', 89.99, 15, 'assets/images/silk-dress.jpg'),
('Casual T-Shirt', 'Comfortable cotton t-shirt with a relaxed fit. Available in multiple colors, perfect for everyday wear.', 19.99, 50, 'assets/images/casual-tshirt.jpg'),
('Pencil Skirt', 'Professional pencil skirt in black. Made from high-quality fabric with a perfect fit for office wear.', 34.99, 35, 'assets/images/pencil-skirt.jpg'),
('Summer Cardigan', 'Lightweight cardigan perfect for layering. Soft knit fabric with a comfortable, relaxed fit.', 24.99, 45, 'assets/images/cardigan.jpg'),
('Evening Gown', 'Stunning evening gown with elegant details. Perfect for weddings, galas, and special events.', 129.99, 10, 'assets/images/evening-gown.jpg'),
('Denim Jacket', 'Classic denim jacket with a modern twist. Versatile piece that goes with everything.', 44.99, 20, 'assets/images/denim-jacket.jpg'),
('Maxi Dress', 'Flowing maxi dress with a bohemian style. Perfect for summer festivals and beach vacations.', 59.99, 18, 'assets/images/maxi-dress.jpg'),
('Blazer', 'Professional blazer in navy blue. Structured fit perfect for business meetings and formal events.', 54.99, 25, 'assets/images/blazer.jpg'),
('Casual Dress', 'Comfortable casual dress with a relaxed fit. Perfect for weekend outings and casual events.', 34.99, 30, 'assets/images/casual-dress.jpg');

-- Create indexes for better performance
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_products_name ON products(name);
CREATE INDEX idx_cart_user ON cart(user_id);
CREATE INDEX idx_cart_product ON cart(product_id);

-- Create view for product summary
CREATE VIEW product_summary AS
SELECT 
    id,
    name,
    description,
    price,
    stock,
    image,
    created_at
FROM products
ORDER BY created_at DESC; 