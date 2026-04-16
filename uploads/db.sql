-- =====================================================
-- Vulnerable E-Commerce CTF Application
-- Database Schema
-- WARNING: This database is INTENTIONALLY INSECURE
-- for cybersecurity education purposes only.
-- =====================================================

CREATE DATABASE IF NOT EXISTS vuln_shop;
USE vuln_shop;

-- =====================================================
-- Users table
-- VULNERABILITY: Passwords stored in PLAIN TEXT
-- =====================================================
DROP TABLE IF EXISTS submissions;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS cart;
DROP TABLE IF EXISTS flags;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,  -- VULN: Plain text passwords
    role ENUM('user', 'admin') DEFAULT 'user',
    full_name VARCHAR(100) DEFAULT '',
    address TEXT DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Products table
-- =====================================================
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT 'default.jpg',
    category VARCHAR(50) DEFAULT 'general',
    stock INT DEFAULT 100,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Reviews table
-- VULNERABILITY: No sanitization on review_text (Stored XSS)
-- =====================================================
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    review_text TEXT NOT NULL,  -- VULN: Stored XSS possible
    rating INT DEFAULT 5,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- =====================================================
-- Cart table
-- =====================================================
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

-- =====================================================
-- Flags table (CTF flags)
-- =====================================================
CREATE TABLE flags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flag VARCHAR(255) NOT NULL UNIQUE,
    vulnerability VARCHAR(100) NOT NULL,
    difficulty ENUM('easy', 'medium', 'hard') NOT NULL,
    points INT NOT NULL,
    hint TEXT DEFAULT NULL,
    description TEXT DEFAULT NULL
) ENGINE=InnoDB;

-- =====================================================
-- Submissions table (flag submissions)
-- =====================================================
CREATE TABLE submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    flag_id INT NOT NULL,
    points INT NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (flag_id) REFERENCES flags(id),
    UNIQUE KEY unique_submission (user_id, flag_id)  -- Prevent duplicates
) ENGINE=InnoDB;

-- =====================================================
-- Seed Data: Admin and Test Users
-- VULNERABILITY: Plain text passwords
-- =====================================================
INSERT INTO users (username, email, password, role, full_name) VALUES
('admin', 'admin@vkart.com', 'admin123', 'admin', 'Administrator'),
('testuser', 'test@vkart.com', 'password123', 'user', 'Test User'),
('john', 'john@vkart.com', 'john2024', 'user', 'John Doe'),
('jane', 'jane@vkart.com', 'jane2024', 'user', 'Jane Smith');

-- =====================================================
-- Seed Data: Products
-- =====================================================
INSERT INTO products (name, description, price, image, category, stock) VALUES
('Gaming Laptop Pro X1', 'High-performance gaming laptop with RTX 4080, 32GB RAM, 1TB SSD. Perfect for competitive gaming and content creation.', 109999.00, 'laptop.jpg', 'electronics', 25),
('Wireless Noise-Cancelling Headphones', 'Premium over-ear headphones with active noise cancellation, 40-hour battery life, and Hi-Res Audio support.', 19999.00, 'headphones.jpg', 'electronics', 50),
('Mechanical Keyboard RGB', 'Cherry MX Blue switches, per-key RGB lighting, aluminum frame. Built for serious gamers and typists.', 12499.00, 'keyboard.jpg', 'electronics', 75),
('4K Ultra HD Monitor 27"', '27-inch IPS display with 4K resolution, 144Hz refresh rate, HDR600, and USB-C connectivity.', 37999.00, 'monitor.jpg', 'electronics', 30),
('Smart Fitness Watch', 'Advanced fitness tracker with heart rate monitor, GPS, sleep tracking, and 7-day battery life.', 16999.00, 'watch.jpg', 'wearables', 100),
('Portable Bluetooth Speaker', 'Waterproof portable speaker with 360-degree sound, 20-hour battery, and built-in power bank.', 6999.00, 'speaker.jpg', 'electronics', 60),
('USB-C Docking Station', 'Universal docking station with dual 4K display support, 100W power delivery, and 10 ports.', 10999.00, 'dock.jpg', 'accessories', 40),
('Cybersecurity Handbook', 'Comprehensive guide to ethical hacking, penetration testing, and security best practices. 2024 Edition.', 4299.00, 'book.jpg', 'books', 200),
('Wireless Gaming Mouse', 'Ultra-lightweight wireless mouse with 25K DPI sensor, 70-hour battery, and programmable buttons.', 7499.00, 'mouse.jpg', 'electronics', 80),
('External SSD 2TB', 'Portable NVMe SSD with 2000MB/s read speeds, USB 3.2 Gen 2, and hardware encryption.', 14999.00, 'ssd.jpg', 'storage', 45);

-- =====================================================
-- Seed Data: Sample Reviews
-- =====================================================
INSERT INTO reviews (product_id, user_id, review_text, rating) VALUES
(1, 2, 'Amazing laptop! Runs all my games at max settings.', 5),
(1, 3, 'Great build quality but runs a bit hot under load.', 4),
(2, 2, 'Best headphones I have ever owned. The noise cancellation is incredible.', 5),
(3, 4, 'Perfect keyboard for coding. The tactile feedback is satisfying.', 5),
(8, 3, 'Essential reading for anyone in cybersecurity. Very well written.', 5);

-- =====================================================
-- Seed Data: CTF Flags
-- =====================================================
INSERT INTO flags (flag, vulnerability, difficulty, points, hint, description) VALUES
-- Easy Flags (50 points each)
('FLAG{sql_injection_login_bypassed}', 'SQL Injection in Login', 'easy', 50,
 'Try entering something special in the username field. What if the query always returns true?',
 'The login form is vulnerable to SQL injection. Bypass authentication using a crafted input.'),

('FLAG{search_sqli_data_leaked}', 'SQL Injection in Search', 'easy', 50,
 'The search box directly inserts your input into a SQL query. Try using UNION SELECT.',
 'The search functionality uses unsanitized input in SQL queries.'),

('FLAG{plaintext_passwords_exposed}', 'Weak Password Storage', 'easy', 50,
 'How are passwords stored? Check if you can find them in their original form.',
 'Passwords are stored without any hashing or encryption.'),

('FLAG{broken_auth_login_bypass}', 'Broken Authentication', 'easy', 50,
 'The authentication check has a logical flaw. Can you trick it?',
 'The login mechanism can be bypassed due to improper validation.'),

('FLAG{html_source_code_revealed}', 'HTML Comment Flag', 'easy', 50,
 'Developers sometimes leave comments in the source code. Have you checked?',
 'A flag is hidden in an HTML comment in the page source.'),

('FLAG{robots_txt_info_leaked}', 'Robots.txt Disclosure', 'easy', 50,
 'Robots tell crawlers where not to go. But they also tell hackers where to look.',
 'The robots.txt file reveals sensitive directory paths.'),

-- Medium Flags (100 points each)
('FLAG{stored_xss_cookie_stolen}', 'Stored XSS in Reviews', 'medium', 100,
 'Product reviews accept any text. What happens if you write JavaScript instead?',
 'Review text is rendered without sanitization, allowing stored XSS attacks.'),

('FLAG{reflected_xss_executed}', 'Reflected XSS in Search', 'medium', 100,
 'Your search query is reflected on the page. Can you make it execute code?',
 'The search term is displayed on the page without proper encoding.'),

('FLAG{idor_user_data_accessed}', 'IDOR in Profile', 'medium', 100,
 'Check the URL when viewing your profile. What happens if you change the number?',
 'User profiles can be accessed by manipulating the user ID parameter.'),

('FLAG{file_upload_shell_uploaded}', 'File Upload Vulnerability', 'medium', 100,
 'The upload form claims to accept images, but does it really check?',
 'The file upload does not properly validate file types, allowing PHP shell upload.'),

('FLAG{hidden_admin_panel_found}', 'Hidden Admin Page', 'medium', 100,
 'Not all pages are linked in the navigation. Try common directory names.',
 'An admin panel exists but is not linked from the main site.'),

-- Hard Flags (200 points each)
('FLAG{blind_sqli_data_extracted}', 'Blind SQL Injection', 'hard', 200,
 'The product page might not show errors, but timing can reveal information.',
 'A blind SQL injection exists in the product detail page.'),

('FLAG{csrf_account_hijacked}', 'CSRF in Account Update', 'hard', 200,
 'The profile update form has no protection against cross-site requests.',
 'Account details can be changed via a forged cross-site request.'),

('FLAG{command_injection_executed}', 'Command Injection', 'hard', 200,
 'The admin diagnostic tool runs system commands. Can you chain your own?',
 'The server diagnostic tool passes user input directly to shell_exec().'),

('FLAG{privilege_escalation_admin}', 'Privilege Escalation', 'hard', 200,
 'User roles are stored somewhere. What if you could change yours?',
 'A user can escalate their privileges to admin through parameter manipulation.'),

('FLAG{directory_listing_exposed}', 'Directory Listing', 'hard', 200,
 'Some directories on the server might show their contents. Try browsing to /uploads/.',
 'Directory listing is enabled on certain directories, exposing sensitive files.');
