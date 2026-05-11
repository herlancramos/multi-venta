<?php
// models/ProductoColor.php
require_once __DIR__ . '/../config/database.php';

class ProductoColor {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByProducto($productoId) {
        $stmt = $this->db->prepare("SELECT * FROM producto_colores WHERE producto_id = ? AND activo = 1 ORDER BY color ASC");
        $stmt->bind_param("i", $productoId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getAll($productoId = null) {
        $sql = "SELECT pc.*, p.nombre AS producto_nombre 
                FROM producto_colores pc 
                LEFT JOIN productos p ON p.id = pc.producto_id";
        if ($productoId) {
            $sql .= " WHERE pc.producto_id = " . intval($productoId);
        }
        $sql .= " ORDER BY pc.color ASC";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM producto_colores WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($productoId, $color, $hexCode, $docenas = 0, $unidades = 0) {
        $stmt = $this->db->prepare("INSERT INTO producto_colores (producto_id, color, hex_code, docenas, unidades, activo) VALUES (?, ?, ?, ?, ?, 1)");
        $stmt->bind_param("issii", $productoId, $color, $hexCode, $docenas, $unidades);
        return $stmt->execute();
    }

    public function update($id, $color, $hexCode, $docenas, $unidades, $activo) {
        $stmt = $this->db->prepare("UPDATE producto_colores SET color=?, hex_code=?, docenas=?, unidades=?, activo=? WHERE id=?");
        $stmt->bind_param("ssiiii", $color, $hexCode, $docenas, $unidades, $activo, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM producto_colores WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function deleteByProducto($productoId) {
        $stmt = $this->db->prepare("DELETE FROM producto_colores WHERE producto_id=?");
        $stmt->bind_param("i", $productoId);
        return $stmt->execute();
    }

    public function updateStock($colorId, $docenas, $unidades) {
        $stmt = $this->db->prepare("UPDATE producto_colores SET docenas=docenas+?, unidades=unidades+? WHERE id=?");
        $stmt->bind_param("iii", $docenas, $unidades, $colorId);
        return $stmt->execute();
    }

    public function descontarStock($colorId, $docenas, $unidades) {
        $stmt = $this->db->prepare("UPDATE producto_colores SET docenas=GREATEST(0, docenas-?), unidades=GREATEST(0, unidades-?) WHERE id=?");
        $stmt->bind_param("iii", $docenas, $unidades, $colorId);
        return $stmt->execute();
    }
}
?>