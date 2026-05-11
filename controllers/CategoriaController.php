<?php
// controllers/CategoriaController.php
require_once __DIR__ . '/../models/Categoria.php';
require_once __DIR__ . '/../config/auth.php';

class CategoriaController {
    private $model;

    public function __construct() {
        $this->model = new Categoria();
    }

    public function getAll($tiendaId = null, $soloActivas = false) {
        return $this->model->getAll($tiendaId, $soloActivas);
    }

    public function getWithProductCount($tiendaId = null) {
        return $this->model->getWithProductCount($tiendaId);
    }

    public function findById($id) {
        return $this->model->findById($id);
    }

    public function create($data) {
        $tiendaId = $data['tienda_id'] ?? currentTiendaId();
        $nombre = trim(sanitize($data['nombre'] ?? ''));
        $descripcion = trim(sanitize($data['descripcion'] ?? ''));
        $orden = intval($data['orden'] ?? 0);
        $icono = trim($data['icono'] ?? '');
        
        if (!$nombre) return ['success' => false, 'message' => 'El nombre es obligatorio'];
        if (!$tiendaId) return ['success' => false, 'message' => 'Tienda no especificada'];
        
        $id = $this->model->create($tiendaId, $nombre, $descripcion, $orden, $icono);
        return $id ? ['success' => true, 'message' => 'Categoría creada correctamente']
                   : ['success' => false, 'message' => 'Error al crear la categoría'];
    }

    public function update($id, $data) {
        $nombre = trim(sanitize($data['nombre'] ?? ''));
        $descripcion = trim(sanitize($data['descripcion'] ?? ''));
        $orden = intval($data['orden'] ?? 0);
        $estado = intval($data['estado'] ?? 1);
        $icono = trim($data['icono'] ?? '');
        
        if (!$nombre) return ['success' => false, 'message' => 'El nombre es obligatorio'];
        
        $ok = $this->model->update($id, $nombre, $descripcion, $orden, $estado, $icono);
        return $ok ? ['success' => true, 'message' => 'Categoría actualizada correctamente']
                   : ['success' => false, 'message' => 'Error al actualizar'];
    }

    public function delete($id) {
        // ✅ Verificar si la categoría tiene productos asociados
        $categorias = $this->model->getWithProductCount();
        foreach ($categorias as $cat) {
            if ($cat['id'] == $id && $cat['total_productos'] > 0) {
                return [
                    'success' => false, 
                    'message' => 'No se puede eliminar: la categoría tiene ' . $cat['total_productos'] . ' producto(s) asociado(s). Primero elimine o reasigne esos productos.'
                ];
            }
        }
        
        // Intentar eliminar
        $ok = $this->model->delete($id);
        return $ok ? ['success' => true, 'message' => 'Categoría eliminada correctamente']
                   : ['success' => false, 'message' => 'Error al eliminar la categoría'];
    }
}
?>