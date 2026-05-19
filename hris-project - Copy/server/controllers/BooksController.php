<?php

require_once __DIR__ . '/../models/Book.php';
require_once __DIR__ . '/../models/BorrowedBook.php';

class BooksController {

    public function addBook($conn) {
        $message = "";

        if (isset($_POST['add'])) {
            $title    = $_POST['title'];
            $author   = $_POST['author'];
            $genre    = $_POST['genre'];
            $quantity = $_POST['quantity'];

            $bookModel = new Book($conn);
            $bookModel->add($title, $author, $genre, $quantity);

            $message = "Book successfully added!";
        }

        return $message;
    }

    public function borrowBook($conn) {
        session_start();

        $user_id  = $_SESSION['user_id'];
        $book_id  = $_GET['id'];

        $borrow_date = date("Y-m-d");
        $due_date    = date("Y-m-d", strtotime("+7 days"));

        $borrowModel = new BorrowedBook($conn);
        $borrowModel->create($user_id, $book_id, $borrow_date, $due_date);

        $bookModel = new Book($conn);
        $bookModel->decrementQty($book_id);

        header("Location: ../../client/views/borrowed_books.php");
        exit;
    }

    public function returnBook($conn) {
        $borrowed_id = $_GET['id'];

        $borrowModel = new BorrowedBook($conn);
        $record      = $borrowModel->getById($borrowed_id);

        $conn->query("INSERT INTO returns(borrowed_id,return_date) VALUES('$borrowed_id',NOW())");

        $borrowModel->delete($borrowed_id);

        if ($record) {
            $bookModel = new Book($conn);
            $bookModel->incrementQty($record['book_id']);
        }

        header("Location: ../../client/views/borrowed_books.php");
        exit;
    }
}
