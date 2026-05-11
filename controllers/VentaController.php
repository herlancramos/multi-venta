<?php
// controllers/VentaController.php
require_once __DIR__ . '/../models/Venta.php';
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/LoteInventario.php';
require_once __DIR__ . '/../config/auth.php';

class VentaController {
    private $model;
    private $productoModel;
    private $loteModel;

    public function __construct() {
        $this->model = new Venta();
        $this->productoModel = new Producto();
        $this->loteModel = new LoteInventario();
    }

    public function getAll($tiendaId = null, $limit = null) {
        return $this->model->getAll($tiendaId, $limit);
    }

    public function findById($id) {
        $venta = $this->model->findById($id);
        if ($venta) {
            $venta['detalle'] = $this->model->getDetalle($id);
        }
        return $venta;
    }

    public function create($items, $tipoPago, $clienteId = null) {
        $tiendaId = currentTiendaId();
        $user = currentUser();
        
        // Validar usuario autenticado
        if (!$user || !isset($user['id'])) {
            return ['success' => false, 'message' => 'Debe iniciar sesión para registrar ventas'];
        }
        
        $usuarioId = $user['id'];
        
        if (empty($items)) {
            return ['success' => false, 'message' => 'El carrito está vacío'];
        }
        
        // Calcular total
        $total = 0;
        foreach ($items as $item) {
            $precio = floatval($item['precio'] ?? 0);
            $cantidad = intval($item['cantidad'] ?? 0);
            $total += $precio * $cantidad;
        }
        
        if ($total <= 0) {
            return ['success' => false, 'message' => 'El total debe ser mayor a 0'];
        }
        
        $descuento = 0;
        
        // Validar tipo de pago
        $tiposValidos = ['efectivo', 'qr', 'transferencia', 'tarjeta'];
        if (!in_array($tipoPago, $tiposValidos)) {
            $tipoPago = 'efectivo';
        }
        
        try {
            $ventaId = $this->model->create($tiendaId, $usuarioId, $clienteId, $total, $descuento, $tipoPago, $items);
            return ['success' => true, 'message' => 'Venta registrada correctamente', 'venta_id' => $ventaId];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al registrar: ' . $e->getMessage()];
        }
    }

    public function updateEstado($id, $estado) {
        $estadosPermitidos = ['pendiente', 'confirmado', 'en_preparacion', 'despachado', 'entregado', 'cancelado'];
        if (!in_array($estado, $estadosPermitidos)) {
            return ['success' => false, 'message' => 'Estado no válido'];
        }
        
        $ok = $this->model->updateEstado($id, $estado);
        return $ok ? ['success' => true, 'message' => 'Estado actualizado']
                   : ['success' => false, 'message' => 'Error al actualizar estado'];
    }

    public function anular($id, $motivo) {
        $ok = $this->model->anular($id, $motivo);
        return $ok ? ['success' => true, 'message' => 'Venta anulada correctamente']
                   : ['success' => false, 'message' => 'Error al anular venta'];
    }

    public function getStats($tiendaId = null) {
        return [
            'total_hoy' => $this->model->getTotalHoy($tiendaId),
            'total_mes' => $this->model->getTotalMes($tiendaId),
            'count_hoy' => $this->model->getCountHoy($tiendaId)  // ← CORREGIDO: count_hoy
        ];
    }
}
?>