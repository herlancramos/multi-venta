<?php
// admin/tiendas.php
$pageTitle = 'Tiendas';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireSuperAdmin();
require_once __DIR__ . '/../controllers/TiendaController.php';
require_once __DIR__ . '/../controllers/UsuarioController.php';

$ctrl = new TiendaController();
$usuarioCtrl = new UsuarioController();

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
    redirect(BASE_URL . '/admin/tiendas.php');
}

$tiendas = $ctrl->getAll();
$usuarios = $usuarioCtrl->getAll();

include __DIR__ . '/../views/partials/header_admin.php';
?>

<div class="table-card">
    <div class="table-card-header">
        <span class="table-card-title">
            <i class="bi bi-building"></i> Tiendas
            <span class="text-muted ms-2">(<?= count($tiendas) ?>)</span>
        </span>
        <button type="button" class="btn btn-primary btn-sm" onclick="abrirModalTienda()">
            <i class="bi bi-plus-lg"></i> Nueva Tienda
        </button>
    </div>

    <?php if (empty($tiendas)): ?>
        <div class="empty-state">
            <i class="bi bi-building"></i>
            <p>No hay tiendas registradas</p>
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Slug</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Estado</th>
                    <th style="width: 90px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tiendas as $t): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($t['nombre']) ?></strong></td>
                    <td><?= htmlspecialchars($t['slug']) ?></td>
                    <td><?= htmlspecialchars($t['telefono'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($t['email_contacto'] ?? '-') ?></td>
                    <td>
                        <span class="badge-status <?= $t['activo'] ? 'badge-active' : 'badge-inactive' ?>">
                            <?= $t['activo'] ? 'Activa' : 'Inactiva' ?>
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm btn-outline-primary" onclick='editarTienda(<?= json_encode($t) ?>)'>
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="eliminarTienda(<?= $t['id'] ?>, '<?= addslashes($t['nombre']) ?>')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Tienda -->
<div class="modal fade" id="modalTienda" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="formTienda">
                <input type="hidden" name="action" id="tiendaAction" value="create">
                <input type="hidden" name="id" id="tiendaId" value="">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTiendaTitle">
                        <i class="bi bi-plus-lg"></i> Nueva Tienda
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre de la tienda *</label>
                        <input type="text" name="nombre" id="tiendaNombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" id="tiendaDescripcion" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" id="tiendaTelefono" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Email contacto</label>
                            <input type="email" name="email" id="tiendaEmail" class="form-control">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Dirección</label>
                        <input type="text" name="direccion" id="tiendaDireccion" class="form-control">
                    </div>
                    <div class="row mt-3">
                        <div class="col-6">
                            <label class="form-label">Color principal</label>
                            <input type="color" name="color_principal" id="tiendaColor" class="form-control" value="#4f46e5">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Estado</label>
                            <select name="activo" id="tiendaEstado" class="form-select">
                                <option value="1">Activa</option>
                                <option value="0">Inactiva</option>
                            </select>
                        </div>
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
function abrirModalTienda() {
    document.getElementById('tiendaAction').value = 'create';
    document.getElementById('tiendaId').value = '';
    document.getElementById('tiendaNombre').value = '';
    document.getElementById('tiendaDescripcion').value = '';
    document.getElementById('tiendaTelefono').value = '';
    document.getElementById('tiendaEmail').value = '';
    document.getElementById('tiendaDireccion').value = '';
    document.getElementById('tiendaColor').value = '#4f46e5';
    document.getElementById('tiendaEstado').value = '1';
    document.getElementById('modalTiendaTitle').innerHTML = '<i class="bi bi-plus-lg"></i> Nueva Tienda';
    new bootstrap.Modal(document.getElementById('modalTienda')).show();
}

function editarTienda(data) {
    document.getElementById('tiendaAction').value = 'update';
    document.getElementById('tiendaId').value = data.id;
    document.getElementById('tiendaNombre').value = data.nombre;
    document.getElementById('tiendaDescripcion').value = data.descripcion || '';
    document.getElementById('tiendaTelefono').value = data.telefono || '';
    document.getElementById('tiendaEmail').value = data.email_contacto || '';
    document.getElementById('tiendaDireccion').value = data.direccion || '';
    document.getElementById('tiendaColor').value = data.color_principal || '#4f46e5';
    document.getElementById('tiendaEstado').value = data.activo;
    document.getElementById('modalTiendaTitle').innerHTML = '<i class="bi bi-pencil"></i> Editar Tienda';
    new bootstrap.Modal(document.getElementById('modalTienda')).show();
}

function eliminarTienda(id, nombre) {
    if (confirm(`¿Eliminar la tienda "${nombre}"?`)) {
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