<?php
require_once __DIR__ . '/../models/Categoria.php';

class CategoriaController {
    private $categoria;

    public function __construct() {
        $this->categoria = new Categoria();
    }

    public function index() {
        $categorias = $this->categoria->getAll();
        $data = ['categorias' => $categorias];
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/categorias/index.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function create() {
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/categorias/create.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion']
            ];
            if ($this->categoria->create($data)) {
                header("Location: " . BASE_URL . "/categoria/index");
                exit;
            } else {
                echo "Error al guardar categoría";
            }
        }
    }

    public function edit($id) {
        $categoria = $this->categoria->getById($id);
        if (!$categoria) {
            header("Location: " . BASE_URL . "/categoria/index");
            exit;
        }
        $data = ['categoria' => $categoria];
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/categorias/edit.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'descripcion' => $_POST['descripcion']
            ];
            if ($this->categoria->update($id, $data)) {
                header("Location: " . BASE_URL . "/categoria/index");
                exit;
            } else {
                echo "Error al actualizar categoría";
            }
        }
    }

    public function delete($id) {
        if ($this->categoria->delete($id)) {
            header("Location: " . BASE_URL . "/categoria/index");
            exit;
        } else {
            echo "Error al eliminar categoría";
        }
    }
}
?>