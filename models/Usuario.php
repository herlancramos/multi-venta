<?php
// models/Usuario.php
require_once __DIR__ . '/../config/database.php';

class Usuario {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getAll($rol = null) {
        $sql = "SELECT id, nombre, email, rol, telefono, tienda_asignada_id, estado, fecha_creacion 
                FROM usuarios";
        if ($rol) {
            $sql .= " WHERE rol = '" . $this->db->escape($rol) . "'";
        }
        $sql .= " ORDER BY fecha_creacion DESC";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getByTienda($tiendaId) {
        $stmt = $this->db->prepare("SELECT id, nombre, email, rol, telefono, estado 
                                    FROM usuarios 
                                    WHERE tienda_asignada_id = ? AND rol IN ('admin_tienda', 'vendedor')
                                    ORDER BY nombre ASC");
        $stmt->bind_param("i", $tiendaId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getClientes() {
        $result = $this->db->query("SELECT id, nombre, email, telefono, direccion, documento_identidad, estado, fecha_creacion 
                                    FROM usuarios 
                                    WHERE rol = 'cliente' 
                                    ORDER BY fecha_creacion DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function create($nombre, $email, $passwordHash, $rol, $telefono = null, $tiendaId = null, $documento = null, $direccion = null) {
        $conn = $this->db->getConnection();
        
        $rolesPermitidos = ['super_admin', 'admin_tienda', 'vendedor', 'cliente'];
        if (!in_array($rol, $rolesPermitidos)) {
            $rol = 'cliente';
        }

        // Limpiar valores
        $nombre = $conn->real_escape_string($nombre);
        $email = $conn->real_escape_string($email);
        $passwordHash = $conn->real_escape_string($passwordHash);
        $rol = $conn->real_escape_string($rol);
        $telefono = !empty($telefono) ? "'" . $conn->real_escape_string($telefono) . "'" : 'NULL';
        $tiendaId = !empty($tiendaId) ? intval($tiendaId) : 'NULL';
        $documento = !empty($documento) ? "'" . $conn->real_escape_string($documento) . "'" : 'NULL';
        $direccion = !empty($direccion) ? "'" . $conn->real_escape_string($direccion) . "'" : 'NULL';
        
        // ✅ CORREGIDO: SQL directo sin bind_param
        $sql = "INSERT INTO usuarios 
                (nombre, email, password, rol, telefono, tienda_asignada_id, documento_identidad, direccion, estado) 
                VALUES 
                ('$nombre', '$email', '$passwordHash', '$rol', $telefono, $tiendaId, $documento, $direccion, 1)";
        
        return $conn->query($sql);
    }

    public function update($id, $nombre, $email, $rol, $telefono = null, $tiendaId = null, $estado = 1) {
        $conn = $this->db->getConnection();
        
        $id = intval($id);
        $nombre = $conn->real_escape_string($nombre);
        $email = $conn->real_escape_string($email);
        $rol = $conn->real_escape_string($rol);
        $telefono = !empty($telefono) ? "'" . $conn->real_escape_string($telefono) . "'" : 'NULL';
        $tiendaId = !empty($tiendaId) ? intval($tiendaId) : 'NULL';
        $estado = intval($estado);
        
        // ✅ CORREGIDO: SQL directo sin bind_param
        $sql = "UPDATE usuarios SET 
                nombre='$nombre', 
                email='$email', 
                rol='$rol', 
                telefono=$telefono, 
                tienda_asignada_id=$tiendaId, 
                estado=$estado 
                WHERE id=$id";
        
        return $conn->query($sql);
    }

    public function updatePassword($id, $passwordHash) {
        $stmt = $this->db->prepare("UPDATE usuarios SET password=? WHERE id=?");
        $stmt->bind_param("si", $passwordHash, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function emailExists($email, $excludeId = null) {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT id FROM usuarios WHERE email=? AND id != ? LIMIT 1");
            $stmt->bind_param("si", $email, $excludeId);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM usuarios WHERE email=? LIMIT 1");
            $stmt->bind_param("s", $email);
        }
        $stmt->execute();
        return (bool)$stmt->get_result()->fetch_assoc();
    }

    public function getStats() {
        $result = $this->db->query("SELECT 
                                    COUNT(*) AS total,
                                    SUM(CASE WHEN rol='super_admin' THEN 1 ELSE 0 END) AS super_admins,
                                    SUM(CASE WHEN rol='admin_tienda' THEN 1 ELSE 0 END) AS admin_tiendas,
                                    SUM(CASE WHEN rol='vendedor' THEN 1 ELSE 0 END) AS vendedores,
                                    SUM(CASE WHEN rol='cliente' THEN 1 ELSE 0 END) AS clientes,
                                    SUM(CASE WHEN estado=1 THEN 1 ELSE 0 END) AS activos
                                    FROM usuarios");
        return $result ? $result->fetch_assoc() : ['total'=>0, 'super_admins'=>0, 'admin_tiendas'=>0, 'vendedores'=>0, 'clientes'=>0, 'activos'=>0];
    }
}
?>