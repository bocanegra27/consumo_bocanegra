<?php
require_once __DIR__ . '/../modelo/AuthService.php';

class AuthController {
    private $authService;

    public function __construct() {
        $this->authService = new AuthService();
    }

    public function showLoginForm() {
        require_once __DIR__ . '/../vista/login.php';
    }

    public function handleLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $result = $this->authService->login($email, $password);
            if ($result && isset($result['token'])) {
                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['jwt_token'] = $result['token'];
                header('Location: index.php?module=dashboard&action=show');
                exit();
            } else {
                $error_message = "Correo o contraseña incorrectos.";
                require_once __DIR__ . '/../vista/login.php';
            }
        } else {
            $this->showLoginForm();
        }
    }

    public function handleLogout() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = array();
        session_destroy();
        header('Location: index.php?module=seguridad&action=showLogin');
        exit();
    }
}