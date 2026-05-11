<?php
// controllers/ReporteController.php
require_once __DIR__ . '/../models/Venta.php';
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/Egreso.php';
require_once __DIR__ . '/../models/Usuario.php';

class ReporteController {
    private $ventaModel;
    private $productoModel;
    private $egresoModel;
    private $usuarioModel;

    public function __construct() {
        $this->ventaModel = new Venta();
        $this->productoModel = new Producto();
        $this->egresoModel = new Egreso();
        $this->usuarioModel = new Usuario();
    }

    public function getVentasPorPeriodo($desde, $hasta, $tiendaId = null) {
        return $this->ventaModel->getVentasRango($desde, $hasta, $tiendaId);
    }

    public function getProductosMasVendidos($limit = 10, $tiendaId = null, $desde = null, $hasta = null) {
        return $this->productoModel->getTopVendidos($limit, $tiendaId, $desde, $hasta);
    }

    public function getResumenMensual($meses = 6, $tiendaId = null) {
        return $this->ventaModel->getResumenMensual($meses, $tiendaId);
    }

    public function getInventarioValorizado($tiendaId = null) {
        return $this->productoModel->getInventarioValorizado($tiendaId);
    }

    public function getGananciasPorPeriodo($desde, $hasta, $tiendaId = null) {
        return $this->ventaModel->getGananciasRango($desde, $hasta, $tiendaId);
    }

    public function getEgresosPorPeriodo($desde, $hasta, $tiendaId = null) {
        return $this->egresoModel->getAll($tiendaId, $desde, $hasta);
    }

    public function getDashboardStats($tiendaId = null) {
        $ventasHoy = $this->ventaModel->getTotalHoy($tiendaId);
        $ventasMes = $this->ventaModel->getTotalMes($tiendaId);
        $egresosMes = $this->egresoModel->getTotalMes($tiendaId);
        $productos = count($this->productoModel->getAll(true, null, $tiendaId));
        $usuarios = count($this->usuarioModel->getAll());
        $ventasCount = count($this->ventaModel->getAll($tiendaId));
        
        $balance = $ventasMes - $egresosMes;
        
        return [
            'ventas_hoy' => $ventasHoy,
            'ventas_mes' => $ventasMes,
            'egresos_mes' => $egresosMes,
            'balance' => $balance,
            'total_productos' => $productos,
            'total_usuarios' => $usuarios,
            'total_ventas' => $ventasCount,
            'ganancia_mes' => $ventasMes - $egresosMes
        ];
    }
}
?>