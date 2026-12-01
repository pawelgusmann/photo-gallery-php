<?php
require_once __DIR__ . '/../models/userModel.php';

function showRegisterForm() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = $_POST['email'];
        $login = $_POST['login'];
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];

        if ($password !== $confirmPassword) {
            $error = "Hasła nie są zgodne.";
        } else {
            $userId = registerUser($email, $login, $password);
            if ($userId) {
                $_SESSION['user_id'] = $userId;
                header('Location: /');
                exit();
            } else {
                $error = "Login jest już zajęty.";
            }
        }
    }

    include __DIR__ . '/../views/header.php';
    include __DIR__ . '/../views/register.php';
    include __DIR__ . '/../views/footer.php';
}

function showLoginForm() {
    if (isset($_SESSION['user_id'])) {
        header('Location: /');
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $login = $_POST['login'];
        $password = $_POST['password'];

        $userId = authenticateUser($login, $password);
        if ($userId) {
            $_SESSION['user_id'] = $userId;
            header('Location: /');
            exit();
        } else {
            $error = "Nieprawidłowy login lub hasło.";
        }
    }

    include __DIR__ . '/../views/header.php';
    include __DIR__ . '/../views/login.php';
    include __DIR__ . '/../views/footer.php';
}

function logout() {
    session_destroy();
    session_regenerate_id();
    
    header('Location: /');
    exit();
}
?>