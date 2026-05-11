<?php
// models/Categoria.php
require_once __DIR__ . '/../config/database.php';

class Categoria {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll($tiendaId = null, $soloActivas = false) {
        $where = [];
        if ($tiendaId) $where[] = "tienda_id = " . intval($tiendaId);
        if ($soloActivas) $where[] = "estado = 1";
        $sql = "SELECT * FROM categorias";
        if (!empty($where)) $sql .= " WHERE " . implode(" AND ", $where);
        $sql .= " ORDER BY orden ASC, nombre ASC";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM categorias WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($tiendaId, $nombre, $descripcion, $orden = 0, $icono = null) {
        $stmt = $this->db->prepare("INSERT INTO categorias (tienda_id, nombre, descripcion, orden, icono, estado) VALUES (?, ?, ?, ?, ?, 1)");
        $stmt->bind_param("issis", $tiendaId, $nombre, $descripcion, $orden, $icono);
        return $stmt->execute() ? $this->db->lastInsertId() : false;
    }

    public function update($id, $nombre, $descripcion, $orden, $estado, $icono = null) {
        $stmt = $this->db->prepare("UPDATE categorias SET nombre=?, descripcion=?, orden=?, estado=?, icono=? WHERE id=?");
        $stmt->bind_param("ssiisi", $nombre, $descripcion, $orden, $estado, $icono, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM categorias WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getWithProductCount($tiendaId = null) {
        $sql = "SELECT c.*, COUNT(p.id) AS total_productos
                FROM categorias c
                LEFT JOIN productos p ON p.categoria_id = c.id AND p.estado = 1";
        if ($tiendaId) $sql .= " WHERE c.tienda_id = " . intval($tiendaId);
        $sql .= " GROUP BY c.id ORDER BY c.orden ASC, c.nombre ASC";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}
?>