<?php
// models/Tienda.php
require_once __DIR__ . '/../config/database.php';

class Tienda {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll($soloActivas = false) {
        $where = $soloActivas ? "WHERE activo = 1" : "";
        $result = $this->db->query("SELECT * FROM tiendas $where ORDER BY nombre ASC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tiendas WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function findBySlug($slug) {
        $stmt = $this->db->prepare("SELECT * FROM tiendas WHERE slug = ?");
        $stmt->bind_param("s", $slug);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($nombre, $slug, $descripcion, $telefono, $email, $direccion, $color = '#4f46e5') {
        $conn = $this->db->getConnection();
        
        // Limpiar valores
        $nombre = $conn->real_escape_string($nombre);
        $slug = $conn->real_escape_string($slug);
        $descripcion = $conn->real_escape_string($descripcion);
        $telefono = $conn->real_escape_string($telefono);
        $email = $conn->real_escape_string($email);
        $direccion = $conn->real_escape_string($direccion);
        $color = $conn->real_escape_string($color);
        
        // ✅ CORREGIDO: SQL directo sin bind_param
        $sql = "INSERT INTO tiendas 
                (nombre, slug, descripcion, telefono, email_contacto, direccion, color_principal, activo) 
                VALUES 
                ('$nombre', '$slug', '$descripcion', '$telefono', '$email', '$direccion', '$color', 1)";
        
        if (!$conn->query($sql)) {
            return false;
        }
        
        return $conn->insert_id;
    }

    public function update($id, $nombre, $slug, $descripcion, $telefono, $email, $direccion, $color, $activo) {
        $conn = $this->db->getConnection();
        
        // Limpiar valores
        $id = intval($id);
        $nombre = $conn->real_escape_string($nombre);
        $slug = $conn->real_escape_string($slug);
        $descripcion = $conn->real_escape_string($descripcion);
        $telefono = $conn->real_escape_string($telefono);
        $email = $conn->real_escape_string($email);
        $direccion = $conn->real_escape_string($direccion);
        $color = $conn->real_escape_string($color);
        $activo = intval($activo);
        
        // ✅ CORREGIDO: SQL directo sin bind_param
        $sql = "UPDATE tiendas SET 
                nombre='$nombre', 
                slug='$slug', 
                descripcion='$descripcion', 
                telefono='$telefono', 
                email_contacto='$email', 
                direccion='$direccion', 
                color_principal='$color', 
                activo=$activo 
                WHERE id=$id";
        
        return $conn->query($sql);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tiendas WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getStats() {
        $result = $this->db->query("SELECT 
                                    COUNT(*) AS total,
                                    SUM(CASE WHEN activo=1 THEN 1 ELSE 0 END) AS activas
                                    FROM tiendas");
        return $result ? $result->fetch_assoc() : ['total'=>0, 'activas'=>0];
    }
}
?>