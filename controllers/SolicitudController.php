<?php
// controllers/SolicitudController.php
require_once __DIR__ . '/../models/SolicitudVendedor.php';
require_once __DIR__ . '/../config/auth.php';

class SolicitudController {
    private $model;

    public function __construct() {
        $this->model = new SolicitudVendedor();
    }

    public function crear($data) {
        $tiendaId = currentTiendaId();
        $adminId = currentUser()['id'];
        $nombre = trim(sanitize($data['nombre'] ?? ''));
        $email = trim(sanitize($data['email'] ?? ''));
        $telefono = trim(sanitize($data['telefono'] ?? ''));
        $motivo = trim(sanitize($data['motivo'] ?? ''));
        
        if (!$nombre || !$email) {
            return ['success' => false, 'message' => 'Nombre y email son obligatorios'];
        }
        
        $ok = $this->model->crear($tiendaId, $adminId, $nombre, $email, $telefono, $motivo);
        return $ok ? ['success' => true, 'message' => 'Solicitud enviada correctamente. El Super Admin la revisará.']
                   : ['success' => false, 'message' => 'Error al enviar la solicitud'];
    }

    public function getPendientes() {
        return $this->model->getPendientes();
    }

    public function getPorTienda($tiendaId) {
        return $this->model->getPorTienda($tiendaId);
    }

    public function aprobar($id, $respuesta) {
        $superAdminId = currentUser()['id'];
        return $this->model->responder($id, $superAdminId, 'aprobada', $respuesta);
    }

    public function rechazar($id, $respuesta) {
        $superAdminId = currentUser()['id'];
        return $this->model->responder($id, $superAdminId, 'rechazada', $respuesta);
    }
}
?>