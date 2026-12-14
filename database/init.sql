CREATE DATABASE IF NOT EXISTS book_management 
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE book_management;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;



CREATE TABLE IF NOT EXISTS books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    created_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    year_published SMALLINT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_books_category FOREIGN KEY (category_id) 
        REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO categories (name) 
VALUES ('Fiction'), ('Science'), ('Technology'), ('History');

INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
VALUES 
('Noli Me Tangere', 'Jose Rizal', '9789712715778', 1, 1887, 5),
('A Brief History of Time', 'Stephen Hawking', '9780553380163', 2, 1988, 3),
('Clean Code', 'Robert C. Martin', '9780132350884', 3, 2008, 2),
('Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', '9780062316097', 4, 2011, 4);