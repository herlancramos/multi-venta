<?php
// controllers/TiendaController.php
require_once __DIR__ . '/../models/Tienda.php';
require_once __DIR__ . '/../config/auth.php';

class TiendaController {
    private $model;

    public function __construct() {
        $this->model = new Tienda();
    }

    public function getAll() {
        return $this->model->getAll();
    }

    public function findById($id) {
        return $this->model->findById($id);
    }

    public function create($data) {
        $nombre = trim(sanitize($data['nombre'] ?? ''));
        $slug = $this->generarSlug($nombre);
        $descripcion = trim($data['descripcion'] ?? '');
        $telefono = trim($data['telefono'] ?? '');
        $email = trim($data['email'] ?? '');
        $direccion = trim($data['direccion'] ?? '');
        $color = trim($data['color_principal'] ?? '#4f46e5');
        
        if (!$nombre) return ['success' => false, 'message' => 'El nombre es obligatorio'];
        
        $id = $this->model->create($nombre, $slug, $descripcion, $telefono, $email, $direccion, $color);
        return $id ? ['success' => true, 'message' => 'Tienda creada correctamente', 'id' => $id]
                   : ['success' => false, 'message' => 'Error al crear la tienda'];
    }

    public function update($id, $data) {
        $nombre = trim(sanitize($data['nombre'] ?? ''));
        $slug = $this->generarSlug($nombre);
        $descripcion = trim($data['descripcion'] ?? '');
        $telefono = trim($data['telefono'] ?? '');
        $email = trim($data['email'] ?? '');
        $direccion = trim($data['direccion'] ?? '');
        $color = trim($data['color_principal'] ?? '#4f46e5');
        $activo = intval($data['activo'] ?? 1);
        
        if (!$nombre) return ['success' => false, 'message' => 'El nombre es obligatorio'];
        
        $ok = $this->model->update($id, $nombre, $slug, $descripcion, $telefono, $email, $direccion, $color, $activo);
        return $ok ? ['success' => true, 'message' => 'Tienda actualizada correctamente']
                   : ['success' => false, 'message' => 'Error al actualizar'];
    }

    public function delete($id) {
        $ok = $this->model->delete($id);
        return $ok ? ['success' => true, 'message' => 'Tienda eliminada correctamente']
                   : ['success' => false, 'message' => 'Error al eliminar'];
    }

    private function generarSlug($texto) {
        $texto = strtolower(trim($texto));
        $texto = preg_replace('/[^a-z0-9-]/', '-', $texto);
        $texto = preg_replace('/-+/', '-', $texto);
        return trim($texto, '-');
    }
}
?>