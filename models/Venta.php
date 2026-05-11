<?php
// models/Venta.php
require_once __DIR__ . '/../config/database.php';

class Venta {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll($tiendaId = null, $limit = null) {
        $where = [];
        if ($tiendaId) $where[] = "v.tienda_id = " . intval($tiendaId);
        $sql = "SELECT v.*, u.nombre AS vendedor_nombre, c.nombre AS cliente_nombre
                FROM ventas v 
                LEFT JOIN usuarios u ON u.id = v.usuario_id
                LEFT JOIN usuarios c ON c.id = v.cliente_id";
        if (!empty($where)) $sql .= " WHERE " . implode(" AND ", $where);
        $sql .= " ORDER BY v.fecha DESC";
        if ($limit) $sql .= " LIMIT " . intval($limit);
        
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT v.*, u.nombre AS vendedor_nombre 
                                    FROM ventas v 
                                    LEFT JOIN usuarios u ON u.id = v.usuario_id 
                                    WHERE v.id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getDetalle($ventaId) {
        $stmt = $this->db->prepare("SELECT vd.*, p.nombre AS producto_nombre 
                                    FROM venta_detalle vd 
                                    LEFT JOIN productos p ON p.id = vd.producto_id 
                                    WHERE vd.venta_id = ?");
        $stmt->bind_param("i", $ventaId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function create($tiendaId, $usuarioId, $clienteId, $total, $descuento, $tipoPago, $items) {
        $conn = $this->db->getConnection();
        
        // Convertir y escapar valores
        $tiendaId = intval($tiendaId);
        $usuarioId = intval($usuarioId);
        $clienteId = !empty($clienteId) ? intval($clienteId) : 'NULL';
        $total = floatval($total);
        $descuento = floatval($descuento);
        $tipoPago = $conn->real_escape_string($tipoPago);
        
        // Insertar venta
        $sql = "INSERT INTO ventas (tienda_id, usuario_id, cliente_id, total, descuento, tipo_pago, estado) 
                VALUES ($tiendaId, $usuarioId, $clienteId, $total, $descuento, '$tipoPago', 'pendiente')";
        
        if (!$conn->query($sql)) {
            throw new Exception("Error al crear venta: " . $conn->error);
        }
        
        $ventaId = $conn->insert_id;

        // Insertar detalle de venta
        foreach ($items as $item) {
            $productoId = intval($item['producto_id'] ?? 0);
            $cantidad = intval($item['cantidad'] ?? 0);
            $tipoUnidad = $conn->real_escape_string($item['tipo_unidad'] ?? 'unidad');
            $precio = floatval($item['precio'] ?? 0);
            $subtotal = floatval($item['subtotal'] ?? ($precio * $cantidad));
            
            $sql2 = "INSERT INTO venta_detalle (venta_id, producto_id, cantidad, tipo_unidad, precio, subtotal) 
                     VALUES ($ventaId, $productoId, $cantidad, '$tipoUnidad', $precio, $subtotal)";
            
            if (!$conn->query($sql2)) {
                throw new Exception("Error al crear detalle: " . $conn->error);
            }
            
            // Actualizar stock
            $cantidadReal = ($tipoUnidad === 'docena') ? $cantidad * 12 : $cantidad;
            $conn->query("UPDATE productos SET stock = stock - $cantidadReal WHERE id = $productoId");
        }
        
        return $ventaId;
    }

    public function updateEstado($id, $estado) {
        $stmt = $this->db->prepare("UPDATE ventas SET estado = ? WHERE id = ?");
        $stmt->bind_param("si", $estado, $id);
        return $stmt->execute();
    }

    public function anular($id, $motivo) {
        $stmt = $this->db->prepare("UPDATE ventas SET estado = 'cancelado', motivo_anulacion = ? WHERE id = ?");
        $stmt->bind_param("si", $motivo, $id);
        return $stmt->execute();
    }

    public function getTotalHoy($tiendaId = null) {
        $sql = "SELECT COALESCE(SUM(total), 0) AS total FROM ventas WHERE DATE(fecha) = CURDATE() AND estado != 'cancelado'";
        if ($tiendaId) $sql .= " AND tienda_id = " . intval($tiendaId);
        $result = $this->db->query($sql);
        return $result ? floatval($result->fetch_assoc()['total']) : 0;
    }

    public function getTotalMes($tiendaId = null) {
        $sql = "SELECT COALESCE(SUM(total), 0) AS total FROM ventas 
                WHERE MONTH(fecha) = MONTH(CURDATE()) AND YEAR(fecha) = YEAR(CURDATE()) AND estado != 'cancelado'";
        if ($tiendaId) $sql .= " AND tienda_id = " . intval($tiendaId);
        $result = $this->db->query($sql);
        return $result ? floatval($result->fetch_assoc()['total']) : 0;
    }

    public function getCountHoy($tiendaId = null) {
        $sql = "SELECT COUNT(*) AS total FROM ventas WHERE DATE(fecha) = CURDATE() AND estado != 'cancelado'";
        if ($tiendaId) {
            $sql .= " AND tienda_id = " . intval($tiendaId);
        }
        $result = $this->db->query($sql);
        return $result ? intval($result->fetch_assoc()['total']) : 0;
    }

    public function getVentasRango($desde, $hasta, $tiendaId = null) {
        $sql = "SELECT v.*, u.nombre AS vendedor_nombre, c.nombre AS cliente_nombre 
                FROM ventas v 
                LEFT JOIN usuarios u ON u.id = v.usuario_id
                LEFT JOIN usuarios c ON c.id = v.cliente_id
                WHERE DATE(v.fecha) BETWEEN '$desde' AND '$hasta'";
        if ($tiendaId) {
            $sql .= " AND v.tienda_id = " . intval($tiendaId);
        }
        $sql .= " ORDER BY v.fecha DESC";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getResumenMensual($meses = 6, $tiendaId = null) {
        $sql = "SELECT 
                    DATE_FORMAT(fecha, '%Y-%m') AS mes,
                    SUM(total) AS ingresos,
                    COUNT(*) AS num_ventas
                FROM ventas 
                WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL $meses MONTH) AND estado != 'cancelado'";
        if ($tiendaId) {
            $sql .= " AND tienda_id = " . intval($tiendaId);
        }
        $sql .= " GROUP BY DATE_FORMAT(fecha, '%Y-%m') ORDER BY mes ASC";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getGananciasRango($desde, $hasta, $tiendaId = null) {
        $sql = "SELECT 
                    COALESCE(SUM(vd.subtotal), 0) AS ingresos,
                    COALESCE(SUM(p.precio_compra * vd.cantidad), 0) AS costos,
                    COALESCE(SUM(vd.subtotal - (p.precio_compra * vd.cantidad)), 0) AS ganancia
                FROM venta_detalle vd
                JOIN ventas v ON v.id = vd.venta_id
                JOIN productos p ON p.id = vd.producto_id
                WHERE v.estado != 'cancelado' AND DATE(v.fecha) BETWEEN '$desde' AND '$hasta'";
        if ($tiendaId) {
            $sql .= " AND v.tienda_id = " . intval($tiendaId);
        }
        $result = $this->db->query($sql);
        return $result ? $result->fetch_assoc() : ['ingresos' => 0, 'costos' => 0, 'ganancia' => 0];
    }
}
?>