<?php
// admin/egresos.php
$pageTitle = 'Egresos';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requirePersonalTienda();
require_once __DIR__ . '/../controllers/EgresoController.php';

$ctrl = new EgresoController();
$tiendaId = currentTiendaId();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $result = null;
    
    if ($action === 'create') {
        $result = $ctrl->create($_POST);
    } elseif ($action === 'update') {
        $result = $ctrl->update(intval($_POST['id']), $_POST);
    } elseif ($action === 'delete') {
        $result = $ctrl->delete(intval($_POST['id']));
    }
    
    if ($result) {
        setFlash($result['success'] ? 'success' : 'error', $result['message']);
    }
    redirect(BASE_URL . '/admin/egresos.php');
}

$egresos = $ctrl->getAll($tiendaId);
$totalMes = $ctrl->getTotalMes($tiendaId);
$totalHoy = array_sum(array_filter($egresos, fn($e) => date('Y-m-d', strtotime($e['fecha'])) === date('Y-m-d')));

include __DIR__ . '/../views/partials/header_admin.php';
?>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Egresos Hoy</div>
                    <div class="stat-value">Bs. <?= number_format($totalHoy, 2) ?></div>
                </div>
                <div class="stat-icon red"><i class="bi bi-cash"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Egresos del Mes</div>
                    <div class="stat-value">Bs. <?= number_format($totalMes, 2) ?></div>
                </div>
                <div class="stat-icon yellow"><i class="bi bi-calendar-month"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Total Registros</div>
                    <div class="stat-value"><?= count($egresos) ?></div>
                </div>
                <div class="stat-icon blue"><i class="bi bi-list"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="table-card">
    <div class="table-card-header">
        <span class="table-card-title">
            <i class="bi bi-wallet2"></i> Registro de Egresos
        </span>
        <button type="button" class="btn btn-primary btn-sm" onclick="abrirModalEgreso()">
            <i class="bi bi-plus-lg"></i> Nuevo Egreso
        </button>
    </div>

    <?php if (empty($egresos)): ?>
        <div class="empty-state">
            <i class="bi bi-wallet2"></i>
            <p>No hay egresos registrados</p>
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Concepto</th>
                    <th>Categoría</th>
                    <th>Monto</th>
                    <th>Fecha</th>
                    <th>Registrado por</th>
                    <th style="width: 90px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($egresos as $e): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($e['concepto']) ?></strong></td>
                    <td>
                        <span class="badge-status">
                            <?= ucfirst($e['categoria_egreso'] ?? 'otros') ?>
                        </span>
                     </td>
                    <td class="text-danger text-money">Bs. <?= number_format($e['monto'], 2) ?></td>
                    <td><?= date('d/m/Y', strtotime($e['fecha'])) ?></td>
                    <td><?= htmlspecialchars($e['usuario_nombre'] ?? '-') ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm btn-outline-primary" onclick='editarEgreso(<?= json_encode($e) ?>)'>
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="eliminarEgreso(<?= $e['id'] ?>, '<?= addslashes($e['concepto']) ?>')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background: var(--bg-primary);">
                    <td colspan="2" class="fw-bold text-end">TOTAL:</td>
                    <td class="text-danger text-money fw-bold">Bs. <?= number_format(array_sum(array_column($egresos, 'monto')), 2) ?></td>
                    <td colspan="3"></td>
                </tr>
            </tfoot>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Egreso -->
<div class="modal fade" id="modalEgreso" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="formEgreso">
                <input type="hidden" name="action" id="egresoAction" value="create">
                <input type="hidden" name="id" id="egresoId" value="">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEgresoTitle">
                        <i class="bi bi-plus-lg"></i> Nuevo Egreso
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Concepto *</label>
                        <input type="text" name="concepto" id="egresoConcepto" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Categoría</label>
                            <select name="categoria" id="egresoCategoria" class="form-select">
                                <option value="proveedor">Proveedor</option>
                                <option value="servicios">Servicios</option>
                                <option value="salarios">Salarios</option>
                                <option value="impuestos">Impuestos</option>
                                <option value="otros">Otros</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Fecha *</label>
                            <input type="date" name="fecha" id="egresoFecha" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Monto (Bs.) *</label>
                        <input type="number" name="monto" id="egresoMonto" class="form-control" required step="0.01" min="0.01">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function abrirModalEgreso() {
    document.getElementById('egresoAction').value = 'create';
    document.getElementById('egresoId').value = '';
    document.getElementById('egresoConcepto').value = '';
    document.getElementById('egresoCategoria').value = 'proveedor';
    document.getElementById('egresoFecha').value = '<?= date('Y-m-d') ?>';
    document.getElementById('egresoMonto').value = '';
    document.getElementById('modalEgresoTitle').innerHTML = '<i class="bi bi-plus-lg"></i> Nuevo Egreso';
    new bootstrap.Modal(document.getElementById('modalEgreso')).show();
}

function editarEgreso(data) {
    document.getElementById('egresoAction').value = 'update';
    document.getElementById('egresoId').value = data.id;
    document.getElementById('egresoConcepto').value = data.concepto;
    document.getElementById('egresoCategoria').value = data.categoria_egreso || 'otros';
    document.getElementById('egresoFecha').value = data.fecha;
    document.getElementById('egresoMonto').value = data.monto;
    document.getElementById('modalEgresoTitle').innerHTML = '<i class="bi bi-pencil"></i> Editar Egreso';
    new bootstrap.Modal(document.getElementById('modalEgreso')).show();
}

function eliminarEgreso(id, concepto) {
    if (confirm(`¿Eliminar el egreso "${concepto}"?`)) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = '<input type="hidden" name="action" value="delete">' +
                        '<input type="hidden" name="id" value="' + id + '">';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include __DIR__ . '/../views/partials/footer_admin.php'; ?>