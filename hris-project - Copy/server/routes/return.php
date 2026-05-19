<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../controllers/BooksController.php';

$controller = new BooksController();
$controller->returnBook($conn);
