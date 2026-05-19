<?php

require_once __DIR__ . '/../config/db.php';

class User {

    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function authenticate($username, $password) {
        $result = $this->conn->query(
            "SELECT * FROM users
             WHERE username='$username' AND password='$password'
             LIMIT 1"
        );
        return ($result->num_rows > 0) ? $result->fetch_assoc() : null;
    }

    public function logLogin($user_id) {
        return $this->conn->query(
            "INSERT INTO system_logs(user_id,logtime) VALUES('$user_id',NOW())"
        );
    }
}
