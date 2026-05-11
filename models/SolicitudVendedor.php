<?php
// models/SolicitudVendedor.php
require_once __DIR__ . '/../config/database.php';

class SolicitudVendedor {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function crear($tiendaId, $adminId, $nombre, $email, $telefono, $motivo) {
        $conn = $this->db->getConnection();
        
        $tiendaId = intval($tiendaId);
        $adminId = intval($adminId);
        $nombre = $conn->real_escape_string($nombre);
        $email = $conn->real_escape_string($email);
        $telefono = $conn->real_escape_string($telefono);
        $motivo = $conn->real_escape_string($motivo);
        
        $sql = "INSERT INTO solicitudes_vendedor (tienda_id, admin_id, nombre_solicitado, email_solicitado, telefono_solicitado, motivo, estado) 
                VALUES ($tiendaId, $adminId, '$nombre', '$email', '$telefono', '$motivo', 'pendiente')";
        
        return $conn->query($sql);
    }

    public function getPendientes() {
        $sql = "SELECT s.*, t.nombre AS tienda_nombre, u.nombre AS admin_nombre 
                FROM solicitudes_vendedor s 
                JOIN tiendas t ON t.id = s.tienda_id 
                JOIN usuarios u ON u.id = s.admin_id 
                WHERE s.estado = 'pendiente' 
                ORDER BY s.fecha_solicitud DESC";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getPorTienda($tiendaId) {
        $sql = "SELECT * FROM solicitudes_vendedor 
                WHERE tienda_id = " . intval($tiendaId) . " 
                ORDER BY fecha_solicitud DESC";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function responder($id, $superAdminId, $estado, $respuesta) {
        $conn = $this->db->getConnection();
        $id = intval($id);
        $superAdminId = intval($superAdminId);
        $estado = $conn->real_escape_string($estado);
        $respuesta = $conn->real_escape_string($respuesta);
        
        $sql = "UPDATE solicitudes_vendedor SET 
                estado='$estado', 
                super_admin_id=$superAdminId, 
                respuesta='$respuesta', 
                fecha_respuesta=NOW() 
                WHERE id=$id";
        
        return $conn->query($sql);
    }
}
?>