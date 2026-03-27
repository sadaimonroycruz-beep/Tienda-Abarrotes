<?php
require_once __DIR__ . '/../models/Venta.php';
require_once __DIR__ . '/../models/Producto.php';

class VentaController {
    private $venta;
    private $producto;

    public function __construct() {
        $this->venta = new Venta();
        $this->producto = new Producto();
    }

    public function index() {
        $ventas = $this->venta->getAll();
        $data = ['ventas' => $ventas];
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/ventas/index.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function create() {
        $productos = $this->producto->getAll();
        $data = ['productos' => $productos];
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/ventas/create.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $productos = [];
            $total = 0;
            for ($i = 0; $i < count($_POST['producto_id']); $i++) {
                $prod = $this->producto->getById($_POST['producto_id'][$i]);
                $cantidad = (int)$_POST['cantidad'][$i];
                if ($cantidad <= 0) continue;
                $subtotal = $prod['precio'] * $cantidad;
                $total += $subtotal;
                $productos[] = [
                    'id_producto' => $_POST['producto_id'][$i],
                    'cantidad' => $cantidad,
                    'precio_unitario' => $prod['precio'],
                    'subtotal' => $subtotal
                ];
            }
            if (empty($productos)) {
                echo "Debe seleccionar al menos un producto válido";
                return;
            }
            $data = [
                'id_user' => $_SESSION['user']['id_user'],
                'total' => $total,
                'productos' => $productos
            ];
            if ($this->venta->create($data)) {
                header("Location: " . BASE_URL . "/venta/index");
                exit;
            } else {
                echo "Error al registrar venta";
            }
        }
    }

    public function show($id) {
        $venta = $this->venta->getById($id);
        if (!$venta) {
            header("Location: " . BASE_URL . "/venta/index");
            exit;
        }
        $data = ['venta' => $venta];
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/ventas/show.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function delete($id) {
        if ($this->venta->delete($id)) {
            header("Location: " . BASE_URL . "/venta/index");
            exit;
        } else {
            echo "Error al eliminar venta";
        }
    }
}
?>