<?php
// models/LoteInventario.php
require_once __DIR__ . '/../config/database.php';

class LoteInventario {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByProducto($productoId) {
        $stmt = $this->db->prepare("SELECT * FROM lotes_inventario 
                                    WHERE producto_id = ? AND activo = 1 AND cantidad_disponible > 0 
                                    ORDER BY fecha_entrada ASC");
        $stmt->bind_param("i", $productoId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getAll($productoId = null) {
        $sql = "SELECT l.*, p.nombre AS producto_nombre 
                FROM lotes_inventario l 
                LEFT JOIN productos p ON p.id = l.producto_id";
        if ($productoId) $sql .= " WHERE l.producto_id = " . intval($productoId);
        $sql .= " ORDER BY l.fecha_entrada ASC";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function create($productoId, $cantidad, $costoUnitario, $fechaEntrada, $referencia = null) {
        $conn = $this->db->getConnection();
        
        // Limpiar valores
        $productoId = intval($productoId);
        $cantidad = intval($cantidad);
        $costoUnitario = floatval($costoUnitario);
        $fechaEntrada = $conn->real_escape_string($fechaEntrada);
        $referencia = !empty($referencia) ? "'" . $conn->real_escape_string($referencia) . "'" : 'NULL';
        
        // ✅ CORREGIDO: SQL directo sin bind_param
        $sql = "INSERT INTO lotes_inventario 
                (producto_id, cantidad_inicial, cantidad_disponible, costo_unitario, fecha_entrada, referencia) 
                VALUES 
                ($productoId, $cantidad, $cantidad, $costoUnitario, '$fechaEntrada', $referencia)";
        
        if (!$conn->query($sql)) {
            return false;
        }
        
        return $conn->insert_id;
    }

    public function descontar($loteId, $cantidad) {
        $conn = $this->db->getConnection();
        $loteId = intval($loteId);
        $cantidad = intval($cantidad);
        
        $ok = $conn->query("UPDATE lotes_inventario SET cantidad_disponible = cantidad_disponible - $cantidad WHERE id = $loteId");
        
        // Si el lote se agotó, desactivarlo
        $conn->query("UPDATE lotes_inventario SET activo = 0 WHERE id = $loteId AND cantidad_disponible <= 0");
        return $ok;
    }

    public function descontarPEPS($productoId, $cantidad) {
        $lotes = $this->getByProducto($productoId);
        $cantidadRestante = $cantidad;
        
        foreach ($lotes as $lote) {
            if ($cantidadRestante <= 0) break;
            
            $descontar = min($lote['cantidad_disponible'], $cantidadRestante);
            $this->descontar($lote['id'], $descontar);
            $cantidadRestante -= $descontar;
        }
        
        return $cantidad - $cantidadRestante;
    }

    public function getStockValorizado($productoId = null) {
        $sql = "SELECT l.*, p.nombre AS producto_nombre, p.precio_venta
                FROM lotes_inventario l 
                LEFT JOIN productos p ON p.id = l.producto_id 
                WHERE l.activo = 1 AND l.cantidad_disponible > 0";
        if ($productoId) $sql .= " AND l.producto_id = " . intval($productoId);
        $sql .= " ORDER BY l.fecha_entrada ASC";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}
?>