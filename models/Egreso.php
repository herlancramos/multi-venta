<?php
// models/Egreso.php
require_once __DIR__ . '/../config/database.php';

class Egreso {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll($tiendaId = null, $desde = null, $hasta = null) {
        $where = [];
        if ($tiendaId) $where[] = "e.tienda_id = " . intval($tiendaId);
        if ($desde) $where[] = "e.fecha >= '" . $this->db->escape($desde) . "'";
        if ($hasta) $where[] = "e.fecha <= '" . $this->db->escape($hasta) . "'";
        
        $sql = "SELECT e.*, u.nombre AS usuario_nombre 
                FROM egresos e 
                LEFT JOIN usuarios u ON u.id = e.usuario_id";
        if (!empty($where)) $sql .= " WHERE " . implode(" AND ", $where);
        $sql .= " ORDER BY e.fecha DESC, e.id DESC";
        
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM egresos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($tiendaId, $usuarioId, $concepto, $monto, $categoria, $fecha, $comprobante = null) {
        $conn = $this->db->getConnection();
        
        // Limpiar y convertir valores
        $tiendaId = intval($tiendaId);
        $usuarioId = intval($usuarioId);
        $concepto = $conn->real_escape_string($concepto);
        $monto = floatval($monto);
        $categoria = $conn->real_escape_string($categoria);
        $fecha = $conn->real_escape_string($fecha);
        $comprobante = !empty($comprobante) ? "'" . $conn->real_escape_string($comprobante) . "'" : 'NULL';
        
        // ✅ CORREGIDO: SQL directo sin bind_param
        $sql = "INSERT INTO egresos (tienda_id, usuario_id, concepto, monto, categoria_egreso, fecha, comprobante_url) 
                VALUES ($tiendaId, $usuarioId, '$concepto', $monto, '$categoria', '$fecha', $comprobante)";
        
        return $conn->query($sql);
    }

    public function update($id, $concepto, $monto, $categoria, $fecha) {
        $conn = $this->db->getConnection();
        
        $id = intval($id);
        $concepto = $conn->real_escape_string($concepto);
        $monto = floatval($monto);
        $categoria = $conn->real_escape_string($categoria);
        $fecha = $conn->real_escape_string($fecha);
        
        // ✅ CORREGIDO: SQL directo sin bind_param
        $sql = "UPDATE egresos SET concepto='$concepto', monto=$monto, categoria_egreso='$categoria', fecha='$fecha' WHERE id=$id";
        
        return $conn->query($sql);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM egresos WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getTotalHoy($tiendaId = null) {
        $sql = "SELECT COALESCE(SUM(monto), 0) AS total FROM egresos 
                WHERE DATE(fecha) = CURDATE()";
        if ($tiendaId) $sql .= " AND tienda_id = " . intval($tiendaId);
        $result = $this->db->query($sql);
        return $result ? floatval($result->fetch_assoc()['total']) : 0;
    }

    public function getTotalMes($tiendaId = null) {
        $sql = "SELECT COALESCE(SUM(monto), 0) AS total FROM egresos 
                WHERE MONTH(fecha) = MONTH(CURDATE()) AND YEAR(fecha) = YEAR(CURDATE())";
        if ($tiendaId) $sql .= " AND tienda_id = " . intval($tiendaId);
        $result = $this->db->query($sql);
        return $result ? floatval($result->fetch_assoc()['total']) : 0;
    }
}
?>