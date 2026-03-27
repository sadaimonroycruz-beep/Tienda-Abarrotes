<?php
require_once __DIR__ . '/../models/Venta.php';
require_once __DIR__ . '/../models/Producto.php';

class HomeController {
    public function __construct() {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    public function index() {
        $ventaModel = new Venta();
        $productoModel = new Producto();

        $ventasHoy = $ventaModel->getVentasHoy();
        $totalPedidos = $ventaModel->getTotalPedidos();
        $totalClientes = $ventaModel->getTotalClientes();
        $ingresosTotales = 0;
        foreach($ventaModel->getAll() as $v) {
            $ingresosTotales += $v['total'];
        }
        $productosBajo = $productoModel->getStockBajo();

        $data = [
            'ventas_hoy' => $ventasHoy['total_ventas'] ?? 0,
            'monto_hoy' => $ventasHoy['monto_total'] ?? 0,
            'total_pedidos' => $totalPedidos['total'] ?? 0,
            'total_clientes' => $totalClientes['total'] ?? 0,
            'ingresos_totales' => $ingresosTotales,
            'productos_bajo' => $productosBajo
        ];

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/home/home.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }
}
?>