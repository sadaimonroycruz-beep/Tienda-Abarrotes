<?php
require_once __DIR__ . '/../models/User.php';

class ProfileController {
    private $userModel;

    public function __construct() {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        $this->userModel = new User();
    }

    public function edit() {
        $user = $this->userModel->getById($_SESSION['user']['id_user']);
        $data = ['user' => $user, 'flash' => $_SESSION['flash'] ?? null];
        unset($_SESSION['flash']);
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/profile/edit.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/profile");
            exit;
        }
        $id = $_SESSION['user']['id_user'];
        $user = $this->userModel->getById($id);
        $first = trim($_POST['first_name'] ?? '');
        $last  = trim($_POST['last_name'] ?? '');
        $current = $_POST['current_password'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['password_confirm'] ?? '';

        if (empty($first) || empty($last)) {
            return $this->flashBack('danger', 'Nombre y apellido obligatorios');
        }
        if (!empty($password)) {
            if (!password_verify($current, $user['password'])) {
                return $this->flashBack('danger', 'Contraseña actual incorrecta');
            }
            if ($password !== $confirm) {
                return $this->flashBack('danger', 'Las contraseñas no coinciden');
            }
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        } else {
            $passwordHash = null;
        }

        // Foto opcional (si quieres mantener, de lo contrario quítala)
        $photo = null;
        if (!empty($_FILES['profile_photo']['name'])) {
            $uploadDir = __DIR__ . '/../../public/uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $name = time() . '_' . basename($_FILES['profile_photo']['name']);
            $path = $uploadDir . $name;
            if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $path)) {
                $photo = 'public/uploads/' . $name;
            }
        }

        $this->userModel->updateProfile($id, [
            'first_name'    => $first,
            'last_name'     => $last,
            'password'      => $passwordHash,
            'profile_photo' => $photo
        ]);
        $_SESSION['user'] = $this->userModel->getById($id);
        $this->flashBack('success', 'Perfil actualizado correctamente');
    }

    private function flashBack($type, $msg) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $msg];
        header("Location: " . BASE_URL . "/profile");
        exit;
    }
}
?>