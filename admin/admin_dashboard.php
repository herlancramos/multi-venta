<?php
// admin/admin_dashboard.php
$pageTitle = 'Mi Tienda';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireAdminTienda();
require_once __DIR__ . '/../models/Venta.php';
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/Egreso.php';

$tiendaId = currentTiendaId();
$ventaModel = new Venta();
$productoModel = new Producto();
$egresoModel = new Egreso();

// ✅ CORREGIDO: Solo un parámetro
$ventasHoy = $ventaModel->getTotalHoy($tiendaId);
$ventasMes = $ventaModel->getTotalMes($tiendaId);
$productos = count($productoModel->getAll(true, null, $tiendaId));
$egresosMes = $egresoModel->getTotalMes($tiendaId);

include __DIR__ . '/../views/partials/header_admin.php';
?>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Ventas Hoy</div>
                    <div class="stat-value">Bs. <?= number_format($ventasHoy, 2) ?></div>
                </div>
                <div class="stat-icon green"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Ventas del Mes</div>
                    <div class="stat-value">Bs. <?= number_format($ventasMes, 2) ?></div>
                </div>
                <div class="stat-icon purple"><i class="bi bi-graph-up"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Productos</div>
                    <div class="stat-value"><?= $productos ?></div>
                </div>
                <div class="stat-icon blue"><i class="bi bi-box-seam"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Egresos del Mes</div>
                    <div class="stat-value">Bs. <?= number_format($egresosMes, 2) ?></div>
                </div>
                <div class="stat-icon red"><i class="bi bi-wallet2"></i></div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/partials/footer_admin.php'; ?>