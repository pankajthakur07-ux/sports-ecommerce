-- ============================================
-- Sports E-Commerce Database
-- ============================================

CREATE DATABASE IF NOT EXISTS sports_ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sports_ecommerce;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    zip VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2),
    stock INT DEFAULT 0,
    brand VARCHAR(100),
    sizes VARCHAR(255),
    images TEXT,
    featured TINYINT(1) DEFAULT 0,
    rating DECIMAL(3,2) DEFAULT 0,
    reviews_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Cart Table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    session_id VARCHAR(255),
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    size VARCHAR(20),
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    subtotal DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) DEFAULT 0,
    shipping DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50),
    payment_status ENUM('pending','paid','failed') DEFAULT 'pending',
    coupon_code VARCHAR(50),
    shipping_name VARCHAR(100),
    shipping_email VARCHAR(150),
    shipping_phone VARCHAR(20),
    shipping_address TEXT,
    shipping_city VARCHAR(100),
    shipping_state VARCHAR(100),
    shipping_zip VARCHAR(20),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT,
    product_name VARCHAR(200),
    product_image VARCHAR(255),
    size VARCHAR(20),
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Reviews Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Coupons Table
CREATE TABLE IF NOT EXISTS coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    discount_type ENUM('percentage','fixed') NOT NULL,
    discount_value DECIMAL(10,2) NOT NULL,
    min_order DECIMAL(10,2) DEFAULT 0,
    max_uses INT DEFAULT NULL,
    used_count INT DEFAULT 0,
    expires_at DATE,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- SEED DATA
-- ============================================

-- Admin User (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@sports.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Categories
INSERT INTO categories (name, slug, description, image) VALUES
('Football', 'football', 'Premium football gear and equipment', 'football.jpg'),
('Basketball', 'basketball', 'Basketball shoes, jerseys and accessories', 'basketball.jpg'),
('Running', 'running', 'Running shoes, apparel and accessories', 'running.jpg'),
('Cricket', 'cricket', 'Cricket bats, balls, pads and protective gear', 'cricket.jpg'),
('Tennis', 'tennis', 'Tennis rackets, balls and apparel', 'tennis.jpg'),
('Fitness', 'fitness', 'Gym equipment, weights and accessories', 'fitness.jpg');

-- Products
INSERT INTO products (category_id, name, slug, description, price, sale_price, stock, brand, sizes, images, featured, rating, reviews_count) VALUES
(1, 'Pro Strike Football Boots', 'pro-strike-football-boots', 'High-performance football boots designed for the modern player. Lightweight synthetic upper with superior ball control.', 4999.00, 3999.00, 50, 'Nike', '6,7,8,9,10,11', 'boot1.jpg', 1, 4.5, 128),
(1, 'Elite Football Jersey', 'elite-football-jersey', 'Professional-grade football jersey with moisture-wicking technology and ergonomic fit.', 1999.00, NULL, 100, 'Adidas', 'S,M,L,XL,XXL', 'jersey1.jpg', 1, 4.2, 89),
(1, 'Match Football', 'match-football', 'FIFA-approved match ball with exceptional durability and consistent flight.', 1499.00, 1199.00, 200, 'Puma', 'One Size', 'ball1.jpg', 0, 4.7, 203),
(2, 'Air Max Basketball Shoes', 'air-max-basketball-shoes', 'Dominate the court with superior cushioning, ankle support and traction pattern.', 6999.00, 5499.00, 40, 'Nike', '7,8,9,10,11,12', 'bball1.jpg', 1, 4.6, 156),
(2, 'NBA Style Jersey', 'nba-style-jersey', 'Breathable mesh jersey inspired by NBA designs. Perfect for games and training.', 2499.00, NULL, 80, 'Adidas', 'S,M,L,XL,XXL', 'jersey2.jpg', 0, 4.1, 67),
(2, 'Professional Basketball', 'professional-basketball', 'Indoor/outdoor composite leather basketball with superior grip and durability.', 1799.00, 1499.00, 150, 'Spalding', 'One Size', 'bball2.jpg', 1, 4.8, 312),
(3, 'UltraBoost Running Shoes', 'ultraboost-running-shoes', 'Revolutionary energy-returning midsole technology for the ultimate running experience.', 8999.00, 7499.00, 60, 'Adidas', '6,7,8,9,10,11', 'run1.jpg', 1, 4.9, 445),
(3, 'Compression Running Tights', 'compression-running-tights', 'Graduated compression tights for improved performance and faster recovery.', 2199.00, NULL, 90, 'Under Armour', 'XS,S,M,L,XL', 'run2.jpg', 0, 4.3, 78),
(3, 'Sport Running Watch', 'sport-running-watch', 'GPS running watch with heart rate monitor, pace tracking and 20-hour battery.', 12999.00, 9999.00, 30, 'Garmin', 'One Size', 'watch1.jpg', 1, 4.7, 234),
(4, 'Pro Cricket Bat', 'pro-cricket-bat', 'English willow cricket bat with superior grain count and exceptional pickup.', 8499.00, 6999.00, 25, 'SS', 'Short Handle,Long Handle', 'bat1.jpg', 1, 4.6, 167),
(4, 'Cricket Helmet', 'cricket-helmet', 'BIS-certified cricket helmet with adjustable grill and premium padding.', 3499.00, 2999.00, 45, 'MRF', 'S,M,L', 'helmet1.jpg', 0, 4.4, 89),
(5, 'Pro Tennis Racket', 'pro-tennis-racket', 'Carbon fiber frame tennis racket with excellent control and power transfer.', 5999.00, 4999.00, 35, 'Wilson', '4 1/4,4 3/8,4 1/2', 'racket1.jpg', 1, 4.5, 123),
(6, 'Adjustable Dumbbell Set', 'adjustable-dumbbell-set', 'Space-saving adjustable dumbbells from 2.5kg to 25kg per hand. Perfect for home gyms.', 15999.00, 12999.00, 20, 'Bowflex', 'One Size', 'dumbbell1.jpg', 1, 4.8, 289),
(6, 'Yoga Mat Premium', 'yoga-mat-premium', 'Non-slip, eco-friendly yoga mat with alignment lines and carrying strap.', 1999.00, 1499.00, 120, 'Manduka', 'One Size', 'yoga1.jpg', 0, 4.6, 178),
(6, 'Pull-up Bar', 'pull-up-bar', 'Heavy-duty doorframe pull-up bar with multiple grip positions. No installation needed.', 2499.00, NULL, 75, 'IronEdge', 'One Size', 'pullup1.jpg', 0, 4.3, 145);

-- Coupons
INSERT INTO coupons (code, discount_type, discount_value, min_order, expires_at) VALUES
('SPORTS10', 'percentage', 10, 500, '2026-12-31'),
('NEWUSER20', 'percentage', 20, 1000, '2026-12-31'),
('FLAT500', 'fixed', 500, 2000, '2026-12-31');
