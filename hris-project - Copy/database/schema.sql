CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

CREATE TABLE IF NOT EXISTS users (
    user_id   INT AUTO_INCREMENT PRIMARY KEY,
    username  VARCHAR(100) NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL,
    role      ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at DATETIME DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS books (
    book_id   INT AUTO_INCREMENT PRIMARY KEY,
    title     VARCHAR(255) NOT NULL,
    author    VARCHAR(255) NOT NULL,
    genre     VARCHAR(100),
    quantity  INT NOT NULL DEFAULT 0,
    status    ENUM('available','unavailable') DEFAULT 'available',
    created_at DATETIME DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS borrowed_books (
    borrowed_id  INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    book_id      INT NOT NULL,
    borrow_date  DATE NOT NULL,
    due_date     DATE NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS returns (
    return_id   INT AUTO_INCREMENT PRIMARY KEY,
    borrowed_id INT NOT NULL,
    return_date DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS system_logs (
    log_id   INT AUTO_INCREMENT PRIMARY KEY,
    user_id  INT NOT NULL,
    logtime  DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);


INSERT INTO users (username, password, role) VALUES
    ('admin',   'admin123', 'admin'),
    ('student1','pass123',  'user'),
    ('student2','pass123',  'user');

INSERT INTO books (title, author, genre, quantity) VALUES
    ('The Great Gatsby',           'F. Scott Fitzgerald', 'Classic',   5),
    ('To Kill a Mockingbird',      'Harper Lee',          'Classic',   3),
    ('1984',                       'George Orwell',       'Dystopian', 4),
    ('Introduction to Algorithms', 'Cormen et al.',       'CS',        2);
