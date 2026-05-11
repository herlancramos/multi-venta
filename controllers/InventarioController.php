<?php
// controllers/InventarioController.php
require_once __DIR__ . '/../models/LoteInventario.php';
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../config/auth.php';

class InventarioController {
    private $loteModel;
    private $productoModel;

    public function __construct() {
        $this->loteModel = new LoteInventario();
        $this->productoModel = new Producto();
    }

    public function getLotesByProducto($productoId) {
        return $this->loteModel->getByProducto($productoId);
    }

    public function getAllLotes($productoId = null) {
        return $this->loteModel->getAll($productoId);
    }

    public function registrarEntrada($productoId, $cantidad, $costoUnitario, $referencia = null) {
        $producto = $this->productoModel->findById($productoId);
        if (!$producto) {
            return ['success' => false, 'message' => 'Producto no encontrado'];
        }
        
        if ($cantidad <= 0) {
            return ['success' => false, 'message' => 'La cantidad debe ser mayor a 0'];
        }
        
        if ($costoUnitario <= 0) {
            return ['success' => false, 'message' => 'El costo unitario debe ser mayor a 0'];
        }
        
        $loteId = $this->loteModel->create($productoId, $cantidad, $costoUnitario, date('Y-m-d'), $referencia);
        
        if ($loteId) {
            $this->productoModel->updateStock($productoId, $cantidad);
            return ['success' => true, 'message' => 'Entrada de inventario registrada correctamente'];
        }
        
        return ['success' => false, 'message' => 'Error al registrar la entrada'];
    }

    public function getStockValorizado($productoId = null) {
        return $this->loteModel->getStockValorizado($productoId);
    }
}
?>