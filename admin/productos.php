<?php
// admin/productos.php
$pageTitle = 'Productos';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requirePersonalTienda();
require_once __DIR__ . '/../controllers/ProductoController.php';
require_once __DIR__ . '/../controllers/CategoriaController.php';

$ctrl = new ProductoController();
$catCtrl = new CategoriaController();
$tiendaId = currentTiendaId();
$categorias = $catCtrl->getAll($tiendaId, true);

// Procesar acciones POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $result = null;
    
    if ($action === 'create') {
        $result = $ctrl->create($_POST, $_FILES);
    } elseif ($action === 'update') {
        $result = $ctrl->update(intval($_POST['id']), $_POST, $_FILES);
    } elseif ($action === 'delete') {
        $result = $ctrl->delete(intval($_POST['id']));
    } elseif ($action === 'delete_imagen') {
        header('Content-Type: application/json');
        echo json_encode($ctrl->deleteImagen(intval($_POST['imagen_id'])));
        exit;
    }
    
    if ($result) {
        setFlash($result['success'] ? 'success' : 'error', $result['message']);
    }
    redirect(BASE_URL . '/admin/productos.php');
}

// Obtener productos
$productos = $ctrl->getAll(false, null, $tiendaId);
$stats = $ctrl->getStats($tiendaId);

include __DIR__ . '/../views/partials/header_admin.php';
?>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Total Productos</div>
                    <div class="stat-value"><?= $stats['total'] ?></div>
                </div>
                <div class="stat-icon blue"><i class="bi bi-box-seam"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Activos</div>
                    <div class="stat-value"><?= $stats['activos'] ?></div>
                </div>
                <div class="stat-icon green"><i class="bi bi-check-circle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Stock Crítico</div>
                    <div class="stat-value"><?= $stats['stock_critico'] ?></div>
                </div>
                <div class="stat-icon yellow"><i class="bi bi-exclamation-triangle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Sin Stock</div>
                    <div class="stat-value"><?= $stats['sin_stock'] ?></div>
                </div>
                <div class="stat-icon red"><i class="bi bi-x-circle"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de productos -->
<div class="table-card">
    <div class="table-card-header">
        <span class="table-card-title">
            <i class="bi bi-box-seam"></i> Productos
            <span class="text-muted ms-2">(<?= count($productos) ?>)</span>
        </span>
        <button type="button" class="btn btn-primary btn-sm" onclick="abrirModalProducto()">
            <i class="bi bi-plus-lg"></i> Nuevo Producto
        </button>
    </div>

    <?php if (empty($productos)): ?>
        <div class="empty-state">
            <i class="bi bi-box-seam"></i>
            <p>No hay productos registrados</p>
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 50px;">Imagen</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th style="width: 120px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $p): 
                    $stockTotal = ($p['stock_docenas'] * $p['unidades_por_docena']) + $p['stock_unidades'];
                    $stockClass = $stockTotal <= $p['stock_minimo'] ? ($stockTotal > 0 ? 'text-warning' : 'text-danger') : 'text-success';
                ?>
                <tr>
                    <td>
                        <?php if ($p['imagen_principal']): ?>
                            <img src="<?= UPLOAD_URL ?>productos/<?= htmlspecialchars($p['imagen_principal']) ?>" 
                                 style="width: 45px; height: 45px; object-fit: cover; border-radius: 8px;">
                        <?php else: ?>
                            <div class="bg-dark text-center" style="width: 45px; height: 45px; line-height: 45px; border-radius: 8px;">
                                <i class="bi bi-image text-muted"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($p['nombre']) ?></strong>
                        <div class="small text-muted"><?= htmlspecialchars(mb_substr($p['descripcion'] ?? '', 0, 50)) ?></div>
                    </td>
                    <td><?= htmlspecialchars($p['categoria_nombre'] ?? '-') ?></td>
                    <td class="text-money">Bs. <?= number_format($p['precio_venta'], 2) ?></td>
                    <td class="<?= $stockClass ?>">
                        <?= $stockTotal ?> unidades
                        <div class="small text-muted"><?= $p['stock_docenas'] ?> doc + <?= $p['stock_unidades'] ?> uni</div>
                    </td>
                    <td>
                        <span class="badge-status <?= $p['estado'] ? 'badge-active' : 'badge-inactive' ?>">
                            <?= $p['estado'] ? 'Activo' : 'Inactivo' ?>
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm btn-outline-info" onclick="verProducto(<?= $p['id'] ?>)">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-primary" 
                                    onclick='editarProducto(<?= json_encode($p) ?>)'>
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" 
                                    onclick="eliminarProducto(<?= $p['id'] ?>, '<?= addslashes($p['nombre']) ?>')">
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

<!-- Modal Producto -->
<div class="modal fade" id="modalProducto" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data" id="formProducto">
                <input type="hidden" name="action" id="prodAction" value="create">
                <input type="hidden" name="id" id="prodId" value="">
                <input type="hidden" name="tienda_id" value="<?= $tiendaId ?>">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalProductoTitle">
                        <i class="bi bi-plus-lg"></i> Nuevo Producto
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-8">
                            <label class="form-label">Nombre *</label>
                            <input type="text" name="nombre" id="prodNombre" class="form-control" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label">Categoría *</label>
                            <select name="categoria_id" id="prodCategoria" class="form-select" required>
                                <option value="">Seleccionar</option>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" id="prodDescripcion" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="row mt-3">
                        <div class="col-4">
                            <label class="form-label">Precio Compra</label>
                            <input type="number" name="precio_compra" id="prodPrecioCompra" class="form-control" step="0.01" value="0">
                        </div>
                        <div class="col-4">
                            <label class="form-label">Precio Venta *</label>
                            <input type="number" name="precio_venta" id="prodPrecioVenta" class="form-control" step="0.01" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label">Precio Docena</label>
                            <input type="number" name="precio_docena" id="prodPrecioDocena" class="form-control" step="0.01" value="0">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-4">
                            <label class="form-label">Unidades/docena</label>
                            <input type="number" name="unidades_por_docena" id="prodUpd" class="form-control" value="12" min="1">
                        </div>
                        <div class="col-4">
                            <label class="form-label">Docenas</label>
                            <input type="number" name="stock_docenas" id="prodDocenas" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-4">
                            <label class="form-label">Unidades sueltas</label>
                            <input type="number" name="stock_unidades" id="prodUnidades" class="form-control" value="0" min="0">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6">
                            <label class="form-label">Stock Mínimo</label>
                            <input type="number" name="stock_minimo" id="prodStockMinimo" class="form-control" value="5" min="0">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Estado</label>
                            <select name="estado" id="prodEstado" class="form-select">
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Imágenes</label>
                        <input type="file" name="imagenes[]" id="prodImagenes" class="form-control" multiple accept="image/*">
                        <div id="imagenesExistentes" class="mt-2"></div>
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

<!-- Modal Ver Producto -->
<div class="modal fade" id="modalVerProducto" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle del Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="verProductoBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let editando = false;
let productoActual = null;

function abrirModalProducto() {
    editando = false;
    document.getElementById('prodAction').value = 'create';
    document.getElementById('prodId').value = '';
    document.getElementById('prodNombre').value = '';
    document.getElementById('prodCategoria').value = '';
    document.getElementById('prodDescripcion').value = '';
    document.getElementById('prodPrecioCompra').value = '0';
    document.getElementById('prodPrecioVenta').value = '';
    document.getElementById('prodPrecioDocena').value = '0';
    document.getElementById('prodUpd').value = '12';
    document.getElementById('prodDocenas').value = '0';
    document.getElementById('prodUnidades').value = '0';
    document.getElementById('prodStockMinimo').value = '5';
    document.getElementById('prodEstado').value = '1';
    document.getElementById('prodImagenes').value = '';
    document.getElementById('imagenesExistentes').innerHTML = '';
    document.getElementById('modalProductoTitle').innerHTML = '<i class="bi bi-plus-lg"></i> Nuevo Producto';
    new bootstrap.Modal(document.getElementById('modalProducto')).show();
}

function editarProducto(data) {
    editando = true;
    document.getElementById('prodAction').value = 'update';
    document.getElementById('prodId').value = data.id;
    document.getElementById('prodNombre').value = data.nombre;
    document.getElementById('prodCategoria').value = data.categoria_id;
    document.getElementById('prodDescripcion').value = data.descripcion || '';
    document.getElementById('prodPrecioCompra').value = data.precio_compra || 0;
    document.getElementById('prodPrecioVenta').value = data.precio_venta;
    document.getElementById('prodPrecioDocena').value = data.precio_docena || 0;
    document.getElementById('prodUpd').value = data.unidades_por_docena || 12;
    document.getElementById('prodDocenas').value = data.stock_docenas || 0;
    document.getElementById('prodUnidades').value = data.stock_unidades || 0;
    document.getElementById('prodStockMinimo').value = data.stock_minimo || 5;
    document.getElementById('prodEstado').value = data.estado;
    document.getElementById('modalProductoTitle').innerHTML = '<i class="bi bi-pencil"></i> Editar Producto';
    
    // Mostrar imágenes existentes
    if (data.imagenes && data.imagenes.length) {
        let html = '<div class="small text-muted mb-2">Imágenes actuales:</div><div class="d-flex gap-2 flex-wrap">';
        data.imagenes.forEach(img => {
            html += `<div class="position-relative" style="width: 80px;" id="img_${img.id}">
                        <img src="<?= UPLOAD_URL ?>productos/${img.ruta_imagen}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" 
                                onclick="eliminarImagen(${img.id})" style="border-radius: 50%; padding: 2px 6px;">&times;</button>
                    </div>`;
        });
        html += '</div>';
        document.getElementById('imagenesExistentes').innerHTML = html;
    } else {
        document.getElementById('imagenesExistentes').innerHTML = '';
    }
    
    new bootstrap.Modal(document.getElementById('modalProducto')).show();
}

function eliminarImagen(imagenId) {
    if (confirm('¿Eliminar esta imagen?')) {
        fetch('<?= BASE_URL ?>/admin/productos.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=delete_imagen&imagen_id=' + imagenId
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.getElementById('img_' + imagenId)?.remove();
                showToast('Imagen eliminada', 'success');
            } else {
                showToast('Error al eliminar', 'danger');
            }
        });
    }
}

function verProducto(id) {
    document.getElementById('verProductoBody').innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>';
    new bootstrap.Modal(document.getElementById('modalVerProducto')).show();
    
    fetch('<?= BASE_URL ?>/admin/productos.php?action=get&id=' + id)
        .then(r => r.json())
        .then(data => {
            let html = `
                <div class="row">
                    <div class="col-md-4">
                        ${data.imagen_principal ? 
                            `<img src="<?= UPLOAD_URL ?>productos/${data.imagen_principal}" class="img-fluid rounded">` :
                            '<div class="bg-dark text-center py-5 rounded"><i class="bi bi-image fs-1 text-muted"></i></div>'}
                    </div>
                    <div class="col-md-8">
                        <h4>${data.nombre}</h4>
                        <p class="text-muted">${data.categoria_nombre || 'Sin categoría'}</p>
                        <p>${data.descripcion || 'Sin descripción'}</p>
                        <hr>
                        <div class="row">
                            <div class="col-6"><strong>Precio Venta:</strong> Bs. ${parseFloat(data.precio_venta).toFixed(2)}</div>
                            <div class="col-6"><strong>Stock:</strong> ${data.stock} unidades</div>
                            <div class="col-6"><strong>Precio Docena:</strong> ${data.precio_docena > 0 ? 'Bs. ' + parseFloat(data.precio_docena).toFixed(2) : 'No aplica'}</div>
                            <div class="col-6"><strong>Stock mínimo:</strong> ${data.stock_minimo}</div>
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('verProductoBody').innerHTML = html;
        });
}

function eliminarProducto(id, nombre) {
    if (confirm(`¿Eliminar el producto "${nombre}"? Esta acción no se puede deshacer.`)) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = '<input type="hidden" name="action" value="delete">' +
                        '<input type="hidden" name="id" value="' + id + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function showToast(msg, type) {
    // Implementación simple de toast
    let div = document.createElement('div');
    div.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed bottom-0 end-0 m-3`;
    div.innerHTML = msg;
    document.body.appendChild(div);
    setTimeout(() => div.remove(), 3000);
}
</script>

<?php include __DIR__ . '/../views/partials/footer_admin.php'; ?>