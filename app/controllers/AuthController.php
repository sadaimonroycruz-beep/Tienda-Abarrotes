<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login() {
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function register() {
        require_once __DIR__ . '/../views/auth/register.php';
    }

    public function processRegister() {
        $data = [
            'first_name' => $_POST['first_name'] ?? '',
            'last_name'  => $_POST['last_name'] ?? '',
            'email'      => $_POST['email'] ?? '',
            'password'   => $_POST['password'] ?? ''
        ];
        if (empty($data['first_name']) || empty($data['last_name']) || empty($data['email']) || empty($data['password'])) {
            echo "⚠️ Todos los campos son obligatorios";
            return;
        }
        if ($this->userModel->findByEmail($data['email'])) {
            echo "⚠️ El correo ya está registrado";
            return;
        }
        if ($this->userModel->createUser($data)) {
            header("Location: " . BASE_URL . "/login");
            exit;
        } else {
            echo "❌ Error al registrar";
        }
    }

    public function processLogin() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        if (empty($email) || empty($password)) {
            echo "⚠️ Ingresa correo y contraseña";
            return;
        }
        $user = $this->userModel->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            header("Location: " . BASE_URL . "/home");
            exit;
        } else {
            echo "❌ Credenciales incorrectas";
        }
    }
}
?>