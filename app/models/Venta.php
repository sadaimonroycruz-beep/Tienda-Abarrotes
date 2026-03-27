<?php
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/Producto.php';

class Venta {
    private $conn;
    private $table = "ventas";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $query = "SELECT v.*, u.first_name, u.last_name 
                  FROM " . $this->table . " v 
                  LEFT JOIN users u ON v.id_user = u.id_user 
                  ORDER BY v.id_venta DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT v.*, u.first_name, u.last_name 
                  FROM " . $this->table . " v 
                  LEFT JOIN users u ON v.id_user = u.id_user 
                  WHERE v.id_venta = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $venta = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($venta) {
            $query2 = "SELECT dv.*, p.nombre as producto_nombre 
                       FROM detalle_ventas dv 
                       JOIN productos p ON dv.id_producto = p.id_producto 
                       WHERE dv.id_venta = :id";
            $stmt2 = $this->conn->prepare($query2);
            $stmt2->bindParam(':id', $id);
            $stmt2->execute();
            $venta['detalles'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        }
        return $venta;
    }

    public function create($data) {
        try {
            $this->conn->beginTransaction();

            $query = "INSERT INTO " . $this->table . " (id_user, total) VALUES (:id_user, :total)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id_user', $data['id_user']);
            $stmt->bindParam(':total', $data['total']);
            $stmt->execute();
            $venta_id = $this->conn->lastInsertId();

            foreach ($data['productos'] as $item) {
                $query2 = "INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal) 
                           VALUES (:id_venta, :id_producto, :cantidad, :precio_unitario, :subtotal)";
                $stmt2 = $this->conn->prepare($query2);
                $stmt2->bindParam(':id_venta', $venta_id);
                $stmt2->bindParam(':id_producto', $item['id_producto']);
                $stmt2->bindParam(':cantidad', $item['cantidad']);
                $stmt2->bindParam(':precio_unitario', $item['precio_unitario']);
                $stmt2->bindParam(':subtotal', $item['subtotal']);
                $stmt2->execute();

                $producto = new Producto();
                $producto->updateStock($item['id_producto'], $item['cantidad']);
            }

            $this->conn->commit();
            return $venta_id;
        } catch(Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id_venta = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getVentasHoy() {
        $query = "SELECT COUNT(*) as total_ventas, SUM(total) as monto_total 
                  FROM " . $this->table . " 
                  WHERE DATE(fecha) = CURDATE()";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getTotalClientes() {
        $query = "SELECT COUNT(DISTINCT id_user) as total FROM ventas";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getTotalPedidos() {
        $query = "SELECT COUNT(*) as total FROM ventas";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>