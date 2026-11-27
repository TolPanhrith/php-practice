-- Library Management System Database
-- Import into phpMyAdmin (database: library_management)

CREATE DATABASE IF NOT EXISTS library_management;
USE library_management;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description VARCHAR(255) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    bio TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author_id INT DEFAULT NULL,
    category_id INT DEFAULT NULL,
    isbn VARCHAR(50) DEFAULT NULL,
    total_copies INT DEFAULT 1,
    available_copies INT DEFAULT 1,
    cover_image VARCHAR(255) DEFAULT NULL,
    added_date DATE DEFAULT (CURRENT_DATE),
    FOREIGN KEY (author_id) REFERENCES authors(id) ON DELETE SET NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) DEFAULT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    class VARCHAR(50) DEFAULT NULL,
    join_date DATE DEFAULT (CURRENT_DATE),
    status VARCHAR(20) DEFAULT 'Active'
);

CREATE TABLE IF NOT EXISTS borrowings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    member_id INT NOT NULL,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE DEFAULT NULL,
    status VARCHAR(20) DEFAULT 'Issued',
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
);

INSERT INTO categories (name, description) VALUES
('Fiction', 'Fictional books'),
('Science', 'Science related books'),
('Self-Help', 'Personal development');

INSERT INTO authors (name, bio) VALUES
('Steve Krug', 'UX author'),
('Don Norman', 'Design author'),
('Robert T. Kiyosaki', 'Finance author');

INSERT INTO books (title, author_id, category_id, isbn, total_copies, available_copies) VALUES
('Don''t Make Me Think', 1, 3, '9780321965516', 5, 3),
('The Design of Everyday Things', 2, 2, '9780465050659', 4, 4),
('Rich Dad Poor Dad', 3, 3, '9781612680194', 6, 5);

INSERT INTO members (name, email, phone, class, status) VALUES
('Wade Warren', 'wade@example.com', '0123456789', '2nd Year Bioch', 'Approved'),
('Robert Fox', 'robert@example.com', '0123456780', '3rd Year Bioch', 'Approved');
