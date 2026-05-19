<?php


require_once __DIR__ . '/../models/User.php';

class AuthController {

    public function login($conn) {
        session_start();

        $error = "";

        if (isset($_POST['login'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $userModel = new User($conn);
            $user      = $userModel->authenticate($username, $password);

            if ($user) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['role']    = $user['role'];

                $userModel->logLogin($user['user_id']);

                if ($user['role'] === 'admin') {
                    header("Location: ../../client/views/admin_dashboard.php");
                } else {
                    header("Location: ../../client/views/user_dashboard.php");
                }
                exit;
            } else {
                $error = "Invalid username or password.";
            }
        }

        return $error;
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: ../../client/index.html");
        exit;
    }
}
