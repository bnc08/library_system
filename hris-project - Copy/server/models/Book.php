<?php

require_once __DIR__ . '/../config/db.php';

class Book {

    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM books");
    }

    public function getById($book_id) {
        $result = $this->conn->query("SELECT * FROM books WHERE book_id='$book_id' LIMIT 1");
        return $result->fetch_assoc();
    }

    public function add($title, $author, $genre, $quantity) {
        return $this->conn->query(
            "INSERT INTO books(title,author,genre,quantity,status)
             VALUES('$title','$author','$genre','$quantity','available')"
        );
    }

    public function decrementQty($book_id) {
        return $this->conn->query(
            "UPDATE books SET quantity=quantity-1 WHERE book_id='$book_id'"
        );
    }

    public function incrementQty($book_id) {
        return $this->conn->query(
            "UPDATE books SET quantity=quantity+1 WHERE book_id='$book_id'"
        );
    }
}
