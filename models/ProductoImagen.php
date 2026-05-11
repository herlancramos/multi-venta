<?php
// models/ProductoImagen.php
require_once __DIR__ . '/../config/database.php';

class ProductoImagen {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByProducto($productoId) {
        $stmt = $this->db->prepare("SELECT * FROM producto_imagenes WHERE producto_id = ? ORDER BY orden ASC");
        $stmt->bind_param("i", $productoId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function create($productoId, $ruta, $orden) {
        $stmt = $this->db->prepare("INSERT INTO producto_imagenes (producto_id, ruta_imagen, orden) VALUES (?, ?, ?)");
        $stmt->bind_param("isi", $productoId, $ruta, $orden);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM producto_imagenes WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function countByProducto($productoId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) AS total FROM producto_imagenes WHERE producto_id = ?");
        $stmt->bind_param("i", $productoId);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()['total'];
    }
}
?>