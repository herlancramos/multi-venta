<?php
// admin/reportes.php
$pageTitle = 'Reportes';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requirePersonalTienda();
require_once __DIR__ . '/../controllers/ReporteController.php';

$ctrl = new ReporteController();
$tiendaId = currentTiendaId();

$desde = $_GET['desde'] ?? date('Y-m-01');
$hasta = $_GET['hasta'] ?? date('Y-m-d');

$ventas = $ctrl->getVentasPorPeriodo($desde, $hasta, $tiendaId);
$productosTop = $ctrl->getProductosMasVendidos(10, $tiendaId, $desde, $hasta);
$ganancias = $ctrl->getGananciasPorPeriodo($desde, $hasta, $tiendaId);
$resumenMensual = $ctrl->getResumenMensual(6, $tiendaId);
$inventarioValorizado = $ctrl->getInventarioValorizado($tiendaId);
$stats = $ctrl->getDashboardStats($tiendaId);

$totalIngresos = array_sum(array_column($ventas, 'total'));
$totalEgresos = array_sum(array_column($ctrl->getEgresosPorPeriodo($desde, $hasta, $tiendaId), 'monto'));
$balance = $totalIngresos - $totalEgresos;

include __DIR__ . '/../views/partials/header_admin.php';
?>

<!-- Filtros -->
<div class="table-card mb-4">
    <div class="table-card-header">
        <span class="table-card-title">Filtros</span>
    </div>
    <div class="p-3">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Desde</label>
                <input type="date" name="desde" class="form-control" value="<?= htmlspecialchars($desde) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Hasta</label>
                <input type="date" name="hasta" class="form-control" value="<?= htmlspecialchars($hasta) ?>">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- KPIs -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Ingresos</div>
                    <div class="stat-value">Bs. <?= number_format($totalIngresos, 2) ?></div>
                </div>
                <div class="stat-icon green"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Egresos</div>
                    <div class="stat-value">Bs. <?= number_format($totalEgresos, 2) ?></div>
                </div>
                <div class="stat-icon red"><i class="bi bi-wallet2"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Balance</div>
                    <div class="stat-value <?= $balance >= 0 ? 'text-success' : 'text-danger' ?>">
                        Bs. <?= number_format($balance, 2) ?>
                    </div>
                </div>
                <div class="stat-icon <?= $balance >= 0 ? 'green' : 'red' ?>"><i class="bi bi-graph-up"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Ventas</div>
                    <div class="stat-value"><?= count($ventas) ?></div>
                </div>
                <div class="stat-icon blue"><i class="bi bi-receipt"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Ventas por período -->
<div class="table-card mb-4">
    <div class="table-card-header">
        <span class="table-card-title">Ventas del período</span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr><th>#</th><th>Fecha</th><th>Cliente</th><th>Total</th><th>Estado</th></tr>
            </thead>
            <tbody>
                <?php foreach ($ventas as $v): ?>
                <tr>
                    <td><?= $v['id'] ?></td>
                    <td><?= date('d/m/Y', strtotime($v['fecha'])) ?></td>
                    <td><?= htmlspecialchars($v['cliente_nombre'] ?? 'General') ?></td>
                    <td class="text-money">Bs. <?= number_format($v['total'], 2) ?></td>
                    <td><span class="badge-status <?= $v['estado'] === 'cancelado' ? 'badge-inactive' : 'badge-active' ?>"><?= $v['estado'] ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr><td colspan="3" class="fw-bold text-end">TOTAL:</td><td class="text-money fw-bold">Bs. <?= number_format($totalIngresos, 2) ?></td><td></td></tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Top productos -->
<div class="table-card mb-4">
    <div class="table-card-header">
        <span class="table-card-title">Top 10 Productos Más Vendidos</span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Producto</th><th>Unidades</th><th>Ingresos</th></tr></thead>
            <tbody>
                <?php foreach ($productosTop as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['nombre'] ?? '-') ?></td>
                    <td><?= $p['total_unidades'] ?? 0 ?></td>
                    <td class="text-money">Bs. <?= number_format($p['total_ingresos'] ?? 0, 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Resumen mensual -->
<div class="table-card">
    <div class="table-card-header">
        <span class="table-card-title">Resumen Mensual</span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Mes</th><th>Ingresos</th><th>Ganancia</th><th>Ventas</th></tr></thead>
            <tbody>
                <?php foreach ($resumenMensual as $r): ?>
                <tr>
                    <td><?= $r['mes'] ?></td>
                    <td class="text-money">Bs. <?= number_format($r['ingresos'] ?? 0, 2) ?></td>
                    <td class="text-money <?= ($r['ganancia'] ?? 0) >= 0 ? 'text-success' : 'text-danger' ?>">
                        Bs. <?= number_format($r['ganancia'] ?? 0, 2) ?>
                    </td>
                    <td><?= $r['num_ventas'] ?? 0 ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../views/partials/footer_admin.php'; ?>