<?php
// views/partials/sidebar_admin.php
$user = currentUser();
$role = $user['rol'];
$initial = strtoupper(substr($user['nombre'], 0, 1));
$currentFile = basename($_SERVER['PHP_SELF']);

$isSuper = ($role === 'super_admin');
$isAdminTienda = ($role === 'admin_tienda');
$isVendedor = ($role === 'vendedor');

// Contar solicitudes pendientes para el Super Admin
$countPendientes = 0;
if ($isSuper && file_exists(__DIR__ . '/../../models/SolicitudVendedor.php')) {
    require_once __DIR__ . '/../../models/SolicitudVendedor.php';
    $solicitudModel = new SolicitudVendedor();
    $countPendientes = count($solicitudModel->getPendientes());
}
?>
<div class="sidebar" id="mainSidebar">
    <!-- BRAND CON LOGO -->
    <div class="sidebar-brand">
        <img src="<?= BASE_URL ?>/assets/img/mvlogo1.jpg" 
             alt="Multi-Venta" 
             class="sidebar-logo-img">
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-section">PRINCIPAL</div>
        
        <?php if ($isSuper): ?>
        <a href="<?= BASE_URL ?>/admin/super_dashboard.php" 
           class="sidebar-link <?= $currentFile === 'super_dashboard.php' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i>
            <span>Super Dashboard</span>
        </a>
        <?php elseif ($isAdminTienda): ?>
        <a href="<?= BASE_URL ?>/admin/admin_dashboard.php" 
           class="sidebar-link <?= $currentFile === 'admin_dashboard.php' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
        <?php elseif ($isVendedor): ?>
        <a href="<?= BASE_URL ?>/admin/vendedor_dashboard.php" 
           class="sidebar-link <?= $currentFile === 'vendedor_dashboard.php' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i>
            <span>Mi Panel</span>
        </a>
        <?php endif; ?>

        <?php if ($isSuper): ?>
        <div class="sidebar-section">ADMINISTRACIÓN</div>
        <a href="<?= BASE_URL ?>/admin/tiendas.php" 
           class="sidebar-link <?= $currentFile === 'tiendas.php' ? 'active' : '' ?>">
            <i class="bi bi-building"></i>
            <span>Tiendas</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/usuarios.php" 
           class="sidebar-link <?= $currentFile === 'usuarios.php' ? 'active' : '' ?>">
            <i class="bi bi-people"></i>
            <span>Usuarios</span>
        </a>
        <?php endif; ?>

        <?php if ($isSuper): ?>
        <div class="sidebar-section">SOLICITUDES</div>
        <a href="<?= BASE_URL ?>/admin/solicitudes_pendientes.php" 
           class="sidebar-link <?= $currentFile === 'solicitudes_pendientes.php' ? 'active' : '' ?>">
            <i class="bi bi-envelope-check"></i>
            <span>Solicitudes <?= $countPendientes > 0 ? '<span class="badge bg-danger ms-1" style="font-size:0.65rem;">'.$countPendientes.'</span>' : '' ?></span>
        </a>
        <?php endif; ?>

        <?php if ($isAdminTienda): ?>
        <div class="sidebar-section">TIENDA</div>
        <a href="<?= BASE_URL ?>/admin/solicitar_vendedor.php" 
           class="sidebar-link <?= $currentFile === 'solicitar_vendedor.php' ? 'active' : '' ?>">
            <i class="bi bi-person-plus"></i>
            <span>Solicitar Vendedor</span>
        </a>
        <?php endif; ?>

        <?php if ($isSuper || $isAdminTienda): ?>
        <div class="sidebar-section">CATÁLOGO</div>
        <a href="<?= BASE_URL ?>/admin/categorias.php" 
           class="sidebar-link <?= $currentFile === 'categorias.php' ? 'active' : '' ?>">
            <i class="bi bi-tags"></i>
            <span>Categorías</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/productos.php" 
           class="sidebar-link <?= $currentFile === 'productos.php' ? 'active' : '' ?>">
            <i class="bi bi-box-seam"></i>
            <span>Productos</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/inventario.php" 
           class="sidebar-link <?= $currentFile === 'inventario.php' ? 'active' : '' ?>">
            <i class="bi bi-archive"></i>
            <span>Inventario (PEPS)</span>
        </a>
        <?php endif; ?>

        <?php if ($isSuper || $isAdminTienda || $isVendedor): ?>
        <div class="sidebar-section">VENTAS</div>
        <a href="<?= BASE_URL ?>/admin/ventas.php" 
           class="sidebar-link <?= $currentFile === 'ventas.php' ? 'active' : '' ?>">
            <i class="bi bi-receipt"></i>
            <span>Nueva Venta</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/egresos.php" 
           class="sidebar-link <?= $currentFile === 'egresos.php' ? 'active' : '' ?>">
            <i class="bi bi-wallet2"></i>
            <span>Egresos</span>
        </a>
        <?php endif; ?>

        <?php if ($isSuper || $isAdminTienda): ?>
        <div class="sidebar-section">REPORTES</div>
        <a href="<?= BASE_URL ?>/admin/reportes.php" 
           class="sidebar-link <?= $currentFile === 'reportes.php' ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line"></i>
            <span>Reportes</span>
        </a>
        <?php endif; ?>

        <?php if ($isSuper): ?>
        <div class="sidebar-section">CONFIGURACIÓN</div>
        <a href="<?= BASE_URL ?>/admin/configuracion.php" 
           class="sidebar-link <?= $currentFile === 'configuracion.php' ? 'active' : '' ?>">
            <i class="bi bi-gear"></i>
            <span>Configuración</span>
        </a>
        <?php endif; ?>

        <div class="sidebar-section">CUENTA</div>
        <a href="<?= BASE_URL ?>/admin/perfil.php" 
           class="sidebar-link <?= $currentFile === 'perfil.php' ? 'active' : '' ?>">
            <i class="bi bi-person-circle"></i>
            <span>Mi Perfil</span>
        </a>
        <a href="<?= BASE_URL ?>/index.php" class="sidebar-link" target="_blank">
            <i class="bi bi-shop"></i>
            <span>Ver Tienda</span>
        </a>
        <a href="<?= BASE_URL ?>/logout.php" class="sidebar-link sidebar-logout">
            <i class="bi bi-box-arrow-right"></i>
            <span>Cerrar Sesión</span>
        </a>
    </nav>

    <div class="sidebar-user">
        <div class="sidebar-avatar"><?= $initial ?></div>
        <div class="sidebar-user-info">
            <div class="sidebar-user-name"><?= htmlspecialchars($user['nombre']) ?></div>
            <div class="sidebar-user-role">
                <?php if($isSuper): ?>Super Admin
                <?php elseif($isAdminTienda): ?>Admin Tienda
                <?php else: ?>Vendedor<?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
/* ========== SIDEBAR ========== */
.sidebar {
    width: 280px;
    background: #1e2130;
    border-right: 1px solid #2a2d3e;
    position: fixed;
    height: 100vh;
    overflow-y: auto;
    transition: width 0.3s;
    z-index: 1000;
    display: flex;
    flex-direction: column;
}

.sidebar::-webkit-scrollbar {
    width: 5px;
}

.sidebar::-webkit-scrollbar-track {
    background: transparent;
}

.sidebar::-webkit-scrollbar-thumb {
    background: #3a3d4e;
    border-radius: 10px;
}

.sidebar.collapsed {
    width: 80px;
}

.sidebar.collapsed .sidebar-logo-img {
    height: 40px !important;
    padding: 0.5rem !important;
}

.sidebar.collapsed .sidebar-link span,
.sidebar.collapsed .sidebar-section,
.sidebar.collapsed .sidebar-user-info {
    display: none;
}

.sidebar.collapsed .sidebar-link {
    justify-content: center;
    padding: 0.75rem;
}

.sidebar.collapsed .sidebar-link i {
    margin-right: 0;
    font-size: 1.4rem;
}

.sidebar.collapsed .sidebar-user {
    justify-content: center;
}

/* Brand con Logo */
.sidebar-brand {
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-bottom: 1px solid #2a2d3e;
    background: #ffffff;
}

.sidebar-logo-img {
    width: 100%;
    height: auto;
    max-height: 150px;
    object-fit: cover;
    display: block;
}

/* Navegación */
.sidebar-nav {
    flex: 1;
    padding: 0.75rem 0;
    overflow-y: auto;
}

.sidebar-section {
    padding: 0.75rem 1.25rem 0.5rem;
    font-size: 0.7rem;
    text-transform: uppercase;
    color: #6b7280 !important;
    letter-spacing: 1px;
    font-weight: 600;
}

.sidebar-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.65rem 1.25rem;
    margin: 2px 0.5rem;
    color: #b0b7c3 !important;
    text-decoration: none;
    transition: all 0.2s;
    border-radius: 8px;
    font-size: 0.9rem;
}

.sidebar-link:hover {
    background: rgba(79, 70, 229, 0.15);
    color: #ffffff !important;
}

.sidebar-link.active {
    background: rgba(79, 70, 229, 0.25);
    color: #c4b5fd !important;
    font-weight: 500;
}

.sidebar-link.active i {
    color: #a78bfa !important;
}

.sidebar-link i {
    font-size: 1.2rem;
    width: 24px;
    text-align: center;
    color: #9ca3af !important;
}

.sidebar-link:hover i,
.sidebar-link.active i {
    color: #a78bfa !important;
}

.sidebar-logout {
    color: #f87171 !important;
}

.sidebar-logout:hover {
    background: rgba(239, 68, 68, 0.15) !important;
    color: #fca5a5 !important;
}

/* Usuario */
.sidebar-user {
    padding: 1rem 1.25rem;
    border-top: 1px solid #2a2d3e;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    background: #161820;
}

.sidebar-avatar {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: linear-gradient(135deg, #4f46e5, #7c3aed) !important;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: #ffffff !important;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.sidebar-user-name {
    font-weight: 600;
    font-size: 0.9rem;
    color: #ffffff !important;
    line-height: 1.3;
}

.sidebar-user-role {
    font-size: 0.75rem;
    color: #a78bfa !important;
    margin-top: 3px;
    font-weight: 500;
}
</style>