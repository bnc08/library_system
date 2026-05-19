<?php


require_once __DIR__ . '/../config/db.php';

class BorrowedBook {

    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getByUser($user_id) {
        return $this->conn->query(
            "SELECT borrowed_books.*, books.title
             FROM borrowed_books
             JOIN books ON borrowed_books.book_id = books.book_id
             WHERE borrowed_books.user_id = '$user_id'"
        );
    }

    public function getAll() {
        return $this->conn->query(
            "SELECT users.username, books.title,
                    borrowed_books.borrow_date, borrowed_books.due_date
             FROM borrowed_books
             JOIN users ON borrowed_books.user_id = users.user_id
             JOIN books ON borrowed_books.book_id = books.book_id"
        );
    }

    public function create($user_id, $book_id, $borrow_date, $due_date) {
        return $this->conn->query(
            "INSERT INTO borrowed_books(user_id,book_id,borrow_date,due_date)
             VALUES('$user_id','$book_id','$borrow_date','$due_date')"
        );
    }

    public function delete($borrowed_id) {
        return $this->conn->query(
            "DELETE FROM borrowed_books WHERE borrowed_id='$borrowed_id'"
        );
    }

    public function getById($borrowed_id) {
        $result = $this->conn->query(
            "SELECT * FROM borrowed_books WHERE borrowed_id='$borrowed_id' LIMIT 1"
        );
        return $result->fetch_assoc();
    }
}
