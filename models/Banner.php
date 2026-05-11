<?php
// models/Banner.php
require_once __DIR__ . '/../config/database.php';

class Banner {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll($tiendaId = null) {
        $sql = "SELECT * FROM banner_carousel";
        if ($tiendaId) $sql .= " WHERE tienda_id = " . intval($tiendaId);
        $sql .= " ORDER BY orden ASC";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getActivos($tiendaId = null) {
        $sql = "SELECT * FROM banner_carousel WHERE activo = 1";
        if ($tiendaId) $sql .= " AND tienda_id = " . intval($tiendaId);
        $sql .= " ORDER BY orden ASC";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM banner_carousel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($tiendaId, $titulo, $subtitulo, $imagen, $enlace, $orden) {
        $stmt = $this->db->prepare("INSERT INTO banner_carousel (tienda_id, titulo, subtitulo, imagen, enlace, orden, activo) VALUES (?, ?, ?, ?, ?, ?, 1)");
        $stmt->bind_param("issssi", $tiendaId, $titulo, $subtitulo, $imagen, $enlace, $orden);
        return $stmt->execute();
    }

    public function update($id, $titulo, $subtitulo, $imagen, $enlace, $orden, $activo) {
        if ($imagen) {
            $stmt = $this->db->prepare("UPDATE banner_carousel SET titulo=?, subtitulo=?, imagen=?, enlace=?, orden=?, activo=? WHERE id=?");
            $stmt->bind_param("ssssiii", $titulo, $subtitulo, $imagen, $enlace, $orden, $activo, $id);
        } else {
            $stmt = $this->db->prepare("UPDATE banner_carousel SET titulo=?, subtitulo=?, enlace=?, orden=?, activo=? WHERE id=?");
            $stmt->bind_param("sssiii", $titulo, $subtitulo, $enlace, $orden, $activo, $id);
        }
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM banner_carousel WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>