<?php
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/Categoria.php';

class ProductoController {
    private $producto;
    private $categoria;

    public function __construct() {
        $this->producto = new Producto();
        $this->categoria = new Categoria();
    }

    public function index() {
        $productos = $this->producto->getAll();
        $data = ['productos' => $productos];
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/productos/index.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function create() {
        $categorias = $this->categoria->getAll();
        $data = ['categorias' => $categorias];
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/productos/create.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id_categoria' => $_POST['id_categoria'] ?: null,
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'precio' => $_POST['precio'],
                'stock' => $_POST['stock']
            ];
            if ($this->producto->create($data)) {
                header("Location: " . BASE_URL . "/producto/index");
                exit;
            } else {
                echo "Error al guardar producto";
            }
        }
    }

    public function edit($id) {
        $producto = $this->producto->getById($id);
        if (!$producto) {
            header("Location: " . BASE_URL . "/producto/index");
            exit;
        }
        $categorias = $this->categoria->getAll();
        $data = [
            'producto' => $producto,
            'categorias' => $categorias
        ];
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/productos/edit.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id_categoria' => $_POST['id_categoria'] ?: null,
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'precio' => $_POST['precio'],
                'stock' => $_POST['stock']
            ];
            if ($this->producto->update($id, $data)) {
                header("Location: " . BASE_URL . "/producto/index");
                exit;
            } else {
                echo "Error al actualizar producto";
            }
        }
    }

    public function delete($id) {
        if ($this->producto->delete($id)) {
            header("Location: " . BASE_URL . "/producto/index");
            exit;
        } else {
            echo "Error al eliminar producto";
        }
    }
}
?>