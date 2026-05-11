<?php
// admin/super_dashboard.php
$pageTitle = 'Super Dashboard';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireSuperAdmin();
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Tienda.php';
require_once __DIR__ . '/../models/Venta.php';
require_once __DIR__ . '/../models/Producto.php';

$userModel = new Usuario();
$tiendaModel = new Tienda();
$ventaModel = new Venta();
$productoModel = new Producto();

$statsUsuarios = $userModel->getStats();
$statsTiendas = $tiendaModel->getStats();
$ventasHoy = $ventaModel->getTotalHoy();
$ventasMes = $ventaModel->getTotalMes();
$productosTotales = count($productoModel->getAll());

include __DIR__ . '/../views/partials/header_admin.php';
?>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Usuarios</div>
                    <div class="stat-value"><?= $statsUsuarios['total'] ?></div>
                    <small class="text-muted"><?= $statsUsuarios['activos'] ?> activos</small>
                </div>
                <div class="stat-icon purple"><i class="bi bi-people"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Tiendas</div>
                    <div class="stat-value"><?= $statsTiendas['total'] ?></div>
                    <small class="text-muted"><?= $statsTiendas['activas'] ?> activas</small>
                </div>
                <div class="stat-icon green"><i class="bi bi-building"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Ventas Hoy</div>
                    <div class="stat-value">Bs. <?= number_format($ventasHoy, 2) ?></div>
                </div>
                <div class="stat-icon blue"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Productos</div>
                    <div class="stat-value"><?= $productosTotales ?></div>
                </div>
                <div class="stat-icon yellow"><i class="bi bi-box-seam"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-6">
        <div class="table-card">
            <div class="table-card-header">
                <span class="table-card-title"><i class="bi bi-people"></i> Usuarios por Rol</span>
                <a href="<?= BASE_URL ?>/admin/usuarios.php" class="btn btn-sm btn-primary">Gestionar</a>
            </div>
            <div class="p-3">
                <div class="d-flex justify-content-between mb-2">
                    <span><i class="bi bi-shield-fill text-purple"></i> Super Admin</span>
                    <span class="fw-bold"><?= $statsUsuarios['super_admins'] ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span><i class="bi bi-building"></i> Admin Tienda</span>
                    <span class="fw-bold"><?= $statsUsuarios['admin_tiendas'] ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span><i class="bi bi-person-badge"></i> Vendedores</span>
                    <span class="fw-bold"><?= $statsUsuarios['vendedores'] ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span><i class="bi bi-person"></i> Clientes</span>
                    <span class="fw-bold"><?= $statsUsuarios['clientes'] ?></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="table-card">
            <div class="table-card-header">
                <span class="table-card-title"><i class="bi bi-gear"></i> Acciones Rápidas</span>
            </div>
            <div class="p-3">
                <a href="<?= BASE_URL ?>/admin/tiendas.php" class="btn btn-outline-primary w-100 mb-2">
                    <i class="bi bi-building"></i> Gestionar Tiendas
                </a>
                <a href="<?= BASE_URL ?>/admin/usuarios.php" class="btn btn-outline-primary w-100 mb-2">
                    <i class="bi bi-person-plus"></i> Crear Usuario
                </a>
                <a href="<?= BASE_URL ?>/admin/configuracion.php" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-gear"></i> Configuración Global
                </a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/partials/footer_admin.php'; ?>