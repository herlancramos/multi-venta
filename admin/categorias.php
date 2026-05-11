<?php
// admin/categorias.php
$pageTitle = 'Categorías';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requirePersonalTienda();
require_once __DIR__ . '/../controllers/CategoriaController.php';

$ctrl = new CategoriaController();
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
    redirect(BASE_URL . '/admin/categorias.php');
}

$categorias = $ctrl->getWithProductCount($tiendaId);
include __DIR__ . '/../views/partials/header_admin.php';
?>

<div class="table-card">
    <div class="table-card-header">
        <span class="table-card-title">
            <i class="bi bi-tags"></i> Categorías
            <span class="text-muted ms-2">(<?= count($categorias) ?>)</span>
        </span>
        <button type="button" class="btn btn-primary btn-sm" onclick="abrirModalCategoria()">
            <i class="bi bi-plus-lg"></i> Nueva Categoría
        </button>
    </div>

    <?php if (empty($categorias)): ?>
        <div class="empty-state">
            <i class="bi bi-tags"></i>
            <p>No hay categorías registradas</p>
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Productos</th>
                    <th>Orden</th>
                    <th>Estado</th>
                    <th style="width: 90px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categorias as $cat): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($cat['nombre']) ?></strong>
                        <?php if ($cat['icono']): ?>
                            <i class="bi bi-<?= htmlspecialchars($cat['icono']) ?> ms-1"></i>
                        <?php endif; ?>
                    </td>
                    <td class="text-muted" style="max-width: 250px;">
                        <?= htmlspecialchars(mb_substr($cat['descripcion'] ?? '', 0, 50)) ?>
                    </td>
                    <td>
                        <span class="badge bg-primary bg-opacity-25 text-primary">
                            <?= (int)$cat['total_productos'] ?>
                        </span>
                    </td>
                    <td><?= (int)$cat['orden'] ?></td>
                    <td>
                        <span class="badge-status <?= $cat['estado'] ? 'badge-active' : 'badge-inactive' ?>">
                            <?= $cat['estado'] ? 'Activa' : 'Inactiva' ?>
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm btn-outline-primary" 
                                    onclick='editarCategoria(<?= json_encode($cat) ?>)'>
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" 
                                    onclick="eliminarCategoria(<?= $cat['id'] ?>, '<?= addslashes($cat['nombre']) ?>')">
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

<!-- Modal Categoría -->
<div class="modal fade" id="modalCategoria" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="formCategoria">
                <input type="hidden" name="action" id="catAction" value="create">
                <input type="hidden" name="id" id="catId" value="">
                <input type="hidden" name="tienda_id" value="<?= $tiendaId ?>">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCategoriaTitle">
                        <i class="bi bi-plus-lg"></i> Nueva Categoría
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" id="catNombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" id="catDescripcion" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Icono</label>
                            <select name="icono" id="catIcono" class="form-select">
                                <option value="">Sin icono</option>
                                <option value="bag">👜 Bolso</option>
                                <option value="phone">📱 Teléfono</option>
                                <option value="laptop">💻 Laptop</option>
                                <option value="house">🏠 Hogar</option>
                                <option value="tshirt">👕 Ropa</option>
                                <option value="shoe">👟 Zapatos</option>
                                <option value="book">📚 Libros</option>
                                <option value="gem">💎 Joyas</option>
                                <option value="bicycle">🚲 Deportes</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Orden</label>
                            <input type="number" name="orden" id="catOrden" class="form-control" value="0" min="0">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" id="catEstado" class="form-select">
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
function abrirModalCategoria() {
    document.getElementById('catAction').value = 'create';
    document.getElementById('catId').value = '';
    document.getElementById('catNombre').value = '';
    document.getElementById('catDescripcion').value = '';
    document.getElementById('catIcono').value = '';
    document.getElementById('catOrden').value = '0';
    document.getElementById('catEstado').value = '1';
    document.getElementById('modalCategoriaTitle').innerHTML = '<i class="bi bi-plus-lg"></i> Nueva Categoría';
    new bootstrap.Modal(document.getElementById('modalCategoria')).show();
}

function editarCategoria(data) {
    document.getElementById('catAction').value = 'update';
    document.getElementById('catId').value = data.id;
    document.getElementById('catNombre').value = data.nombre;
    document.getElementById('catDescripcion').value = data.descripcion || '';
    document.getElementById('catIcono').value = data.icono || '';
    document.getElementById('catOrden').value = data.orden || 0;
    document.getElementById('catEstado').value = data.estado;
    document.getElementById('modalCategoriaTitle').innerHTML = '<i class="bi bi-pencil"></i> Editar Categoría';
    new bootstrap.Modal(document.getElementById('modalCategoria')).show();
}

function eliminarCategoria(id, nombre) {
    if (confirm('¿Eliminar la categoría "' + nombre + '"?')) {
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