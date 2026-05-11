<?php
// admin/vendedor_dashboard.php
$pageTitle = 'Mi Panel';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireVendedor();
require_once __DIR__ . '/../controllers/VentaController.php';
require_once __DIR__ . '/../controllers/ProductoController.php';

$ventaCtrl = new VentaController();
$productoCtrl = new ProductoController();
$tiendaId = currentTiendaId();
$userId = currentUser()['id'];

$ventasHoy = $ventaCtrl->getStats($tiendaId);
$misVentas = $ventaCtrl->getAll($tiendaId);
$productos = $productoCtrl->getAll(true, null, $tiendaId);

include __DIR__ . '/../views/partials/header_admin.php';
?>

<style>
/* Estilos específicos para el dashboard del vendedor */
.stat-card {
    background: #1a1d24 !important;
    border: 1px solid #2d2f3e !important;
    border-radius: 12px !important;
    padding: 1.25rem !important;
}

.stat-label {
    color: #9ca3af !important;
    font-size: 0.8rem !important;
    font-weight: 500 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
}

.stat-value {
    color: #e5e7eb !important;
    font-size: 1.5rem !important;
    font-weight: 700 !important;
}

.stat-icon {
    width: 45px;
    height: 45px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
}

.stat-icon.green { background: rgba(16,185,129,0.2); color: #10b981; }
.stat-icon.blue { background: rgba(59,130,246,0.2); color: #3b82f6; }
.stat-icon.purple { background: rgba(139,92,246,0.2); color: #a78bfa; }

.table-card {
    background: #1a1d24 !important;
    border: 1px solid #2d2f3e !important;
    border-radius: 12px !important;
    overflow: hidden;
}

.table-card-header {
    background: #1a1d24 !important;
    border-bottom: 1px solid #2d2f3e !important;
    padding: 1rem 1.25rem !important;
}

.table-card-title {
    color: #e5e7eb !important;
    font-weight: 600 !important;
}

.table-card .p-3 {
    color: #e5e7eb !important;
}

.table-card .p-3 p {
    color: #e5e7eb !important;
}

.table-card .p-3 strong {
    color: #ffffff !important;
}

.table-card .p-3 i {
    color: #4f46e5 !important;
    margin-right: 0.5rem;
}

.table-card .text-muted {
    color: #9ca3af !important;
}

.table-card hr {
    border-color: #2d2f3e !important;
}

.btn-outline-primary {
    color: #a78bfa !important;
    border-color: #4f46e5 !important;
    background: transparent !important;
}

.btn-outline-primary:hover {
    background: #4f46e5 !important;
    color: #ffffff !important;
}
</style>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">💰 Ventas Hoy</div>
                    <div class="stat-value">Bs. <?= number_format($ventasHoy['total_hoy'], 2) ?></div>
                </div>
                <div class="stat-icon green"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">📦 Productos</div>
                    <div class="stat-value"><?= count($productos) ?></div>
                </div>
                <div class="stat-icon blue"><i class="bi bi-box-seam"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">🧾 Mis Ventas</div>
                    <div class="stat-value"><?= count($misVentas) ?></div>
                </div>
                <div class="stat-icon purple"><i class="bi bi-receipt"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-6">
        <div class="table-card">
            <div class="table-card-header">
                <span class="table-card-title"><i class="bi bi-lightning-charge"></i> Acciones Rápidas</span>
            </div>
            <div class="p-4">
                <div class="d-grid gap-3">
                    <a href="<?= BASE_URL ?>/admin/ventas.php" class="btn btn-primary py-3">
                        <i class="bi bi-cart3"></i> 🛒 Nueva Venta
                    </a>
                    <a href="<?= BASE_URL ?>/admin/productos.php" class="btn btn-outline-primary py-3">
                        <i class="bi bi-box-seam"></i> 📦 Ver Productos
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="table-card">
            <div class="table-card-header">
                <span class="table-card-title"><i class="bi bi-info-circle"></i> Información</span>
            </div>
            <div class="p-4">
                <div class="d-flex align-items-center mb-3">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, #4f46e5, #7c3aed); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; color: white; margin-right: 1rem;">
                        <?= strtoupper(substr(currentUser()['nombre'], 0, 1)) ?>
                    </div>
                    <div>
                        <strong style="color: #ffffff; font-size: 1.1rem;"><?= htmlspecialchars(currentUser()['nombre']) ?></strong>
                        <div style="color: #a78bfa; font-size: 0.85rem;">Vendedor</div>
                    </div>
                </div>
                <hr style="border-color: #2d2f3e;">
                <p style="color: #e5e7eb !important;">
                    <i class="bi bi-building" style="color: #4f46e5;"></i> 
                    <strong>Tienda asignada:</strong> <?= htmlspecialchars($tiendaName ?? 'Tienda Principal') ?>
                </p>
                <div style="background: rgba(79,70,229,0.1); border: 1px solid rgba(79,70,229,0.3); border-radius: 8px; padding: 1rem; margin-top: 1rem;">
                    <i class="bi bi-info-circle" style="color: #4f46e5;"></i>
                    <span style="color: #9ca3af; font-size: 0.9rem;">Para registrar una venta, ve a la sección <strong style="color: #e5e7eb;">"Nueva Venta"</strong></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/partials/footer_admin.php'; ?>