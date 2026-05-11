<?php
// controllers/EgresoController.php
require_once __DIR__ . '/../models/Egreso.php';
require_once __DIR__ . '/../config/auth.php';

class EgresoController {
    private $model;

    public function __construct() {
        $this->model = new Egreso();
    }

    public function getAll($tiendaId = null, $desde = null, $hasta = null) {
        return $this->model->getAll($tiendaId, $desde, $hasta);
    }

    public function findById($id) {
        return $this->model->findById($id);
    }

    public function create($data) {
        $tiendaId = $data['tienda_id'] ?? currentTiendaId();
        $usuarioId = currentUser()['id'];
        $concepto = trim(sanitize($data['concepto'] ?? ''));
        $monto = floatval($data['monto'] ?? 0);
        $categoria = $data['categoria'] ?? 'otros';
        $fecha = $data['fecha'] ?? date('Y-m-d');
        
        if (!$concepto) return ['success' => false, 'message' => 'El concepto es obligatorio'];
        if ($monto <= 0) return ['success' => false, 'message' => 'El monto debe ser mayor a 0'];
        
        $ok = $this->model->create($tiendaId, $usuarioId, $concepto, $monto, $categoria, $fecha);
        return $ok ? ['success' => true, 'message' => 'Egreso registrado correctamente']
                   : ['success' => false, 'message' => 'Error al registrar egreso'];
    }

    public function update($id, $data) {
        $concepto = trim(sanitize($data['concepto'] ?? ''));
        $monto = floatval($data['monto'] ?? 0);
        $categoria = $data['categoria'] ?? 'otros';
        $fecha = $data['fecha'] ?? date('Y-m-d');
        
        if (!$concepto) return ['success' => false, 'message' => 'El concepto es obligatorio'];
        if ($monto <= 0) return ['success' => false, 'message' => 'El monto debe ser mayor a 0'];
        
        $ok = $this->model->update($id, $concepto, $monto, $categoria, $fecha);
        return $ok ? ['success' => true, 'message' => 'Egreso actualizado correctamente']
                   : ['success' => false, 'message' => 'Error al actualizar'];
    }

    public function delete($id) {
        $ok = $this->model->delete($id);
        return $ok ? ['success' => true, 'message' => 'Egreso eliminado correctamente']
                   : ['success' => false, 'message' => 'Error al eliminar'];
    }

    public function getTotalHoy($tiendaId = null) {
        return $this->model->getTotalHoy($tiendaId);
    }

    public function getTotalMes($tiendaId = null) {
        return $this->model->getTotalMes($tiendaId);
    }
}
?>