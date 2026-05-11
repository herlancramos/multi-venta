<?php
// models/Configuracion.php
require_once __DIR__ . '/../config/database.php';

class Configuracion {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function get($clave, $default = '') {
        $stmt = $this->db->prepare("SELECT valor FROM configuracion_sitio WHERE clave = ?");
        $stmt->bind_param("s", $clave);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row ? $row['valor'] : $default;
    }

    public function getAll() {
        $result = $this->db->query("SELECT * FROM configuracion_sitio");
        $data = [];
        if ($result) {
            foreach ($result->fetch_all(MYSQLI_ASSOC) as $row) {
                $data[$row['clave']] = $row['valor'];
            }
        }
        return $data;
    }

    public function set($clave, $valor) {
        $stmt = $this->db->prepare("UPDATE configuracion_sitio SET valor = ? WHERE clave = ?");
        $stmt->bind_param("ss", $valor, $clave);
        return $stmt->execute();
    }

    public function setMultiple($data) {
        foreach ($data as $clave => $valor) {
            $this->set($clave, $valor);
        }
        return true;
    }
}
?>