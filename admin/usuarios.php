<?php
// admin/usuarios.php
$pageTitle = 'Usuarios';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireSuperAdmin();
require_once __DIR__ . '/../controllers/UsuarioController.php';
require_once __DIR__ . '/../models/Tienda.php';

$ctrl = new UsuarioController();
$tiendaModel = new Tienda();
$tiendas = $tiendaModel->getAll();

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
    redirect(BASE_URL . '/admin/usuarios.php');
}

$usuarios = $ctrl->getAll();
$currentUserId = currentUser()['id'];
include __DIR__ . '/../views/partials/header_admin.php';
?>

<div class="table-card">
    <div class="table-card-header">
        <span class="table-card-title">
            <i class="bi bi-people"></i> Usuarios
            <span class="text-muted ms-2">(<?= count($usuarios) ?>)</span>
        </span>
        <button type="button" class="btn btn-primary btn-sm" onclick="abrirModalUsuario()">
            <i class="bi bi-person-plus"></i> Nuevo Usuario
        </button>
    </div>

    <?php if (empty($usuarios)): ?>
        <div class="empty-state">
            <i class="bi bi-people"></i>
            <p>No hay usuarios registrados</p>
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Teléfono</th>
                    <th>Tienda</th>
                    <th>Estado</th>
                    <th style="width: 90px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($u['nombre']) ?></strong>
                        <?php if ($u['id'] == $currentUserId): ?>
                            <span class="badge bg-info ms-1">Tú</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                        <?php
                        $badgeClass = '';
                        $rolNombre = '';
                        switch ($u['rol']) {
                            case 'super_admin':
                                $badgeClass = 'badge-admin';
                                $rolNombre = 'Super Admin';
                                break;
                            case 'admin_tienda':
                                $badgeClass = 'badge-active';
                                $rolNombre = 'Admin Tienda';
                                break;
                            case 'vendedor':
                                $badgeClass = 'badge-vendor';
                                $rolNombre = 'Vendedor';
                                break;
                            default:
                                $badgeClass = 'badge-status';
                                $rolNombre = 'Cliente';
                        }
                        ?>
                        <span class="badge-status <?= $badgeClass ?>"><?= $rolNombre ?></span>
                    </td>
                    <td><?= htmlspecialchars($u['telefono'] ?? '-') ?></td>
                    <td>
                        <?php
                        $tienda = array_filter($tiendas, fn($t) => $t['id'] == $u['tienda_asignada_id']);
                        echo htmlspecialchars($tienda ? reset($tienda)['nombre'] : '-');
                        ?>
                    </td>
                    <td>
                        <span class="badge-status <?= $u['estado'] ? 'badge-active' : 'badge-inactive' ?>">
                            <?= $u['estado'] ? 'Activo' : 'Inactivo' ?>
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm btn-outline-primary" 
                                    onclick='editarUsuario(<?= json_encode($u) ?>)'>
                                <i class="bi bi-pencil"></i>
                            </button>
                            <?php if ($u['id'] != $currentUserId && $u['rol'] !== 'super_admin'): ?>
                            <button class="btn btn-sm btn-outline-danger" 
                                    onclick="eliminarUsuario(<?= $u['id'] ?>, '<?= addslashes($u['nombre']) ?>')">
                                <i class="bi bi-trash"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Usuario -->
<div class="modal fade" id="modalUsuario" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="formUsuario">
                <input type="hidden" name="action" id="userAction" value="create">
                <input type="hidden" name="id" id="userId" value="">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalUsuarioTitle">
                        <i class="bi bi-person-plus"></i> Nuevo Usuario
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre completo *</label>
                        <input type="text" name="nombre" id="userNombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" id="userEmail" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" id="passLabel">Contraseña *</label>
                        <input type="password" name="password" id="userPassword" class="form-control">
                        <small id="passHint" class="text-muted" style="display: none;">Dejar vacío para no cambiar</small>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Rol</label>
                            <select name="rol" id="userRol" class="form-select">
                                <option value="super_admin">Super Administrador</option>
                                <option value="admin_tienda">Administrador de Tienda</option>
                                <option value="vendedor">Vendedor</option>
                                <option value="cliente">Cliente</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" id="userTelefono" class="form-control">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Tienda Asignada</label>
                        <select name="tienda_id" id="userTienda" class="form-select">
                            <option value="">Sin tienda</option>
                            <?php foreach ($tiendas as $t): ?>
                                <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" id="userEstado" class="form-select">
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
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
let editando = false;

function abrirModalUsuario() {
    editando = false;
    document.getElementById('userAction').value = 'create';
    document.getElementById('userId').value = '';
    document.getElementById('userNombre').value = '';
    document.getElementById('userEmail').value = '';
    document.getElementById('userPassword').value = '';
    document.getElementById('userPassword').required = true;
    document.getElementById('passLabel').innerHTML = 'Contraseña *';
    document.getElementById('passHint').style.display = 'none';
    document.getElementById('userTelefono').value = '';
    document.getElementById('userTienda').value = '';
    document.getElementById('userEstado').value = '1';
    document.getElementById('modalUsuarioTitle').innerHTML = '<i class="bi bi-person-plus"></i> Nuevo Usuario';
    new bootstrap.Modal(document.getElementById('modalUsuario')).show();
}

function editarUsuario(data) {
    editando = true;
    document.getElementById('userAction').value = 'update';
    document.getElementById('userId').value = data.id;
    document.getElementById('userNombre').value = data.nombre;
    document.getElementById('userEmail').value = data.email;
    document.getElementById('userPassword').value = '';
    document.getElementById('userPassword').required = false;
    document.getElementById('passLabel').innerHTML = 'Nueva Contraseña (opcional)';
    document.getElementById('passHint').style.display = 'block';
    document.getElementById('userTelefono').value = data.telefono || '';
    document.getElementById('userTienda').value = data.tienda_asignada_id || '';
    document.getElementById('userEstado').value = data.estado;
    document.getElementById('userRol').value = data.rol;
    document.getElementById('modalUsuarioTitle').innerHTML = '<i class="bi bi-pencil"></i> Editar Usuario';
    new bootstrap.Modal(document.getElementById('modalUsuario')).show();
}

function eliminarUsuario(id, nombre) {
    if (confirm('¿Eliminar al usuario "' + nombre + '"?')) {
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