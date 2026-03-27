<?php
class Router {
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $url = $this->getUrl();
        $ruta = empty($url) ? 'login' : strtolower($url[0]);

        switch ($ruta) {
            case 'login':
                require_once __DIR__ . '/../controllers/AuthController.php';
                (new AuthController())->login();
                break;
            case 'register':
                require_once __DIR__ . '/../controllers/AuthController.php';
                (new AuthController())->register();
                break;
            case 'process_login':
                require_once __DIR__ . '/../controllers/AuthController.php';
                (new AuthController())->processLogin();
                break;
            case 'process_register':
                require_once __DIR__ . '/../controllers/AuthController.php';
                (new AuthController())->processRegister();
                break;
            case 'home':
            case 'dashboard':
                require_once __DIR__ . '/../controllers/HomeController.php';
                (new HomeController())->index();
                break;
            case 'logout':
                session_destroy();
                header("Location: " . BASE_URL . "/login");
                exit;
            case 'profile':
                require_once __DIR__ . '/../controllers/ProfileController.php';
                (new ProfileController())->edit();
                break;
            case 'update_profile':
                require_once __DIR__ . '/../controllers/ProfileController.php';
                (new ProfileController())->update();
                break;

            // Categorías
            case 'categoria':
                require_once __DIR__ . '/../controllers/CategoriaController.php';
                $controller = new CategoriaController();
                $action = $url[1] ?? 'index';
                if ($action == 'edit' && isset($url[2])) {
                    $controller->edit($url[2]);
                } elseif ($action == 'update' && isset($url[2])) {
                    $controller->update($url[2]);
                } elseif ($action == 'delete' && isset($url[2])) {
                    $controller->delete($url[2]);
                } elseif (method_exists($controller, $action)) {
                    $controller->$action();
                } else {
                    $controller->index();
                }
                break;

            // Productos
            case 'producto':
                require_once __DIR__ . '/../controllers/ProductoController.php';
                $controller = new ProductoController();
                $action = $url[1] ?? 'index';
                if ($action == 'edit' && isset($url[2])) {
                    $controller->edit($url[2]);
                } elseif ($action == 'update' && isset($url[2])) {
                    $controller->update($url[2]);
                } elseif ($action == 'delete' && isset($url[2])) {
                    $controller->delete($url[2]);
                } elseif (method_exists($controller, $action)) {
                    $controller->$action();
                } else {
                    $controller->index();
                }
                break;

            // Ventas
            case 'venta':
                require_once __DIR__ . '/../controllers/VentaController.php';
                $controller = new VentaController();
                $action = $url[1] ?? 'index';
                if ($action == 'show' && isset($url[2])) {
                    $controller->show($url[2]);
                } elseif ($action == 'delete' && isset($url[2])) {
                    $controller->delete($url[2]);
                } elseif (method_exists($controller, $action)) {
                    $controller->$action();
                } else {
                    $controller->index();
                }
                break;

            default:
                require_once __DIR__ . '/../controllers/AuthController.php';
                (new AuthController())->login();
                break;
        }
    }

    private function getUrl() {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        return [];
    }
}
?>