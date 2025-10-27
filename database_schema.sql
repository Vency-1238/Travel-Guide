-- Travel Guide Database Schema
-- Create Database
CREATE DATABASE IF NOT EXISTS travel_guide_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE travel_guide_db;

-- Users Table (Travelers)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admins Table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Packages Table
CREATE TABLE IF NOT EXISTS packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    destination VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    duration_days INT NOT NULL,
    main_image_url VARCHAR(255),
    is_featured BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_destination (destination),
    INDEX idx_is_featured (is_featured)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Package Gallery Table
CREATE TABLE IF NOT EXISTS package_gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    package_id INT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE,
    INDEX idx_package_id (package_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bookings Table
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    package_id INT NOT NULL,
    travel_date DATE NOT NULL,
    num_travelers INT NOT NULL,
    total_cost DECIMAL(10, 2) NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Canceled') DEFAULT 'Pending',
    booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_package_id (package_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Sample Data

-- Admin User (password: admin123)
INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample Users (password: password123)
INSERT INTO users (name, email, password) VALUES
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample Packages
INSERT INTO packages (title, destination, description, price, duration_days, main_image_url, is_featured) VALUES
('Paris Adventure', 'Paris, France', 'Explore the romantic city of Paris. Visit the Eiffel Tower, Louvre Museum, and enjoy authentic French cuisine. Includes guided tours, accommodation, and breakfast.', 1299.99, 7, 'paris-main.jpg', 1),
('Tokyo Discovery', 'Tokyo, Japan', 'Experience the vibrant culture of Tokyo. Visit ancient temples, modern skyscrapers, and taste authentic Japanese food. Includes bullet train pass and hotel stay.', 1899.50, 10, 'tokyo-main.jpg', 1),
('Bali Beach Retreat', 'Bali, Indonesia', 'Relax on pristine beaches, explore rice terraces, and discover Balinese culture. Includes beachfront villa, spa treatments, and island tours.', 999.00, 5, 'bali-main.jpg', 0),
('Swiss Alps Expedition', 'Interlaken, Switzerland', 'Adventure through the majestic Swiss Alps. Skiing, mountain hiking, and breathtaking views. Includes ski passes, mountain lodge, and equipment rental.', 2199.99, 8, 'swiss-main.jpg', 1);

-- Sample Package Gallery Images
INSERT INTO package_gallery (package_id, image_url) VALUES
(1, 'paris-eiffel.jpg'),
(1, 'paris-louvre.jpg'),
(1, 'paris-seine.jpg'),
(2, 'tokyo-temple.jpg'),
(2, 'tokyo-shibuya.jpg'),
(2, 'tokyo-fuji.jpg'),
(3, 'bali-beach.jpg'),
(3, 'bali-temple.jpg'),
(3, 'bali-rice-terrace.jpg'),
(4, 'swiss-mountains.jpg'),
(4, 'swiss-skiing.jpg'),
(4, 'swiss-village.jpg');

-- Sample Bookings
INSERT INTO bookings (user_id, package_id, travel_date, num_travelers, total_cost, status) VALUES
(1, 1, '2025-06-15', 2, 2599.98, 'Confirmed'),
(1, 3, '2025-08-20', 2, 1998.00, 'Pending'),
(2, 2, '2025-07-10', 1, 1899.50, 'Confirmed');
