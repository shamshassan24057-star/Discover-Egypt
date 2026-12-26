
CREATE DATABASE IF NOT EXISTS discover_egypt
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE discover_egypt;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    title VARCHAR(180) NOT NULL,
    content TEXT NOT NULL,
    location VARCHAR(150) NOT NULL,
    image_url VARCHAR(600) NULL,
    status ENUM('published','draft') NOT NULL DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_posts_categories
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    INDEX idx_posts_status_created (status, created_at),
    INDEX idx_posts_category (category_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS comments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL,
    content TEXT NOT NULL,
    status ENUM('pending','approved','rejected')
        NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_comments_posts
        FOREIGN KEY (post_id)
        REFERENCES posts(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    INDEX idx_comments_post_status (post_id, status),
    INDEX idx_comments_status_created (status, created_at)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO categories (name, description) VALUES
('Ancient Wonders', 'Monuments and archaeological sites'),
('Nile & Culture', 'River experiences and cultural destinations'),
('Red Sea Escapes', 'Coastal destinations and nature')
ON DUPLICATE KEY UPDATE
description = VALUES(description);

INSERT INTO posts
(category_id, title, content, location, image_url, status)
VALUES

(
    (SELECT id FROM categories WHERE name='Ancient Wonders'),
    'The Great Pyramids of Giza',
    'Standing on the edge of Cairo, the Great Pyramids are among the most recognizable monuments in the world. Built as royal tombs during Egypt’s Old Kingdom, they continue to inspire visitors with their scale, history, and enduring mystery. Visit the Giza Plateau to see the pyramids and the Great Sphinx in one unforgettable journey.',
    'Giza, Egypt',
    'https://upload.wikimedia.org/wikipedia/commons/c/c0/The_Great_Pyramids_of_Giza_in_Egypt.jpg',
    'published'
),

(
    (SELECT id FROM categories WHERE name='Ancient Wonders'),
    'Karnak Temple',
    'Karnak is a vast temple complex near Luxor, developed over many centuries by generations of ancient Egyptian rulers. Its monumental columns, carved reliefs, and sacred lake reveal the ambition and artistry of ancient Thebes.',
    'Luxor, Egypt',
    'https://upload.wikimedia.org/wikipedia/commons/thumb/a/aa/Karnak_temple_complex_12.jpg/1280px-Karnak_temple_complex_12.jpg',
    'published'
),

(
    (SELECT id FROM categories WHERE name='Nile & Culture'),
    'Philae Temple',
    'Set on Agilkia Island near Aswan, Philae Temple is dedicated to the goddess Isis. The temple complex was carefully relocated to protect it from rising waters after the construction of the Aswan High Dam. A boat ride across the Nile adds to the experience.',
    'Aswan, Egypt',
    'https://upload.wikimedia.org/wikipedia/commons/6/65/Flickr_-_archer10_%28Dennis%29_-_Egypt-6A-025.jpg',
    'published'
),

(
    (SELECT id FROM categories WHERE name='Red Sea Escapes'),
    'The Red Sea Coast',
    'Egypt’s Red Sea coast is known for clear water, colorful coral reefs, and beautiful desert landscapes. Coastal towns offer opportunities to relax by the sea and discover the region’s remarkable marine environment.',
    'Hurghada, Egypt',
    'https://upload.wikimedia.org/wikipedia/commons/6/65/Gesundes_Korallenriff_im_Roten_Meer_1.jpg',
    'published'
);
