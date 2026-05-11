<?php
// admin/inventario.php
$pageTitle = 'Control de Inventario';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requirePersonalTienda();
require_once __DIR__ . '/../controllers/ProductoController.php';
require_once __DIR__ . '/../controllers/InventarioController.php';

$productoCtrl = new ProductoController();
$inventarioCtrl = new InventarioController();
$tiendaId = currentTiendaId();

// ✅ AGREGADO: Procesar ver lotes via AJAX
if (isset($_GET['action']) && $_GET['action'] === 'get_lotes' && isset($_GET['id'])) {
    header('Content-Type: application/json');
    $lotesProducto = $inventarioCtrl->getLotesByProducto(intval($_GET['id']));
    echo json_encode($lotesProducto);
    exit;
}

// Procesar acciones POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $result = null;
    
    if ($action === 'add_lote') {
        $result = $inventarioCtrl->registrarEntrada(
            intval($_POST['producto_id']),
            intval($_POST['cantidad']),
            floatval($_POST['costo_unitario']),
            $_POST['referencia'] ?? null
        );
    }
    
    if ($result) {
        setFlash($result['success'] ? 'success' : 'error', $result['message']);
    }
    redirect(BASE_URL . '/admin/inventario.php');
}

$productos = $productoCtrl->getAll(false, null, $tiendaId);
$lotes = $inventarioCtrl->getAllLotes();

include __DIR__ . '/../views/partials/header_admin.php';
?>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabStock">
            <i class="bi bi-box-seam"></i> Stock Actual
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabLotes">
            <i class="bi bi-archive"></i> Lotes PEPS
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabEntrada">
            <i class="bi bi-plus-circle"></i> Registrar Entrada
        </button>
    </li>
</ul>

<div class="tab-content">
    <!-- TAB 1: Stock Actual -->
    <div class="tab-pane fade show active" id="tabStock">
        <div class="table-card">
            <div class="table-card-header">
                <span class="table-card-title">Inventario Actual</span>
                <input type="text" id="buscarStock" class="form-control form-control-sm" placeholder="Buscar..." style="width: 200px;">
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Docenas</th>
                            <th>Unidades</th>
                            <th>Total</th>
                            <th>Stock Mínimo</th>
                            <th>Estado</th>
                            <th>Lotes</th>
                        </tr>
                    </thead>
                    <tbody id="tablaStock">
                        <?php foreach ($productos as $p): 
                            $total = ($p['stock_docenas'] * $p['unidades_por_docena']) + $p['stock_unidades'];
                            $critico = $total <= $p['stock_minimo'] && $total > 0;
                            $sinStock = $total == 0;
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($p['nombre']) ?></strong></td>
                            <td><?= htmlspecialchars($p['categoria_nombre'] ?? '-') ?></td>
                            <td><?= $p['stock_docenas'] ?> doc</td>
                            <td><?= $p['stock_unidades'] ?> uni</td>
                            <td>
                                <span class="<?= $sinStock ? 'text-danger' : ($critico ? 'text-warning' : 'text-success') ?>">
                                    <?= $total ?> uni
                                </span>
                            </td>
                            <td><?= $p['stock_minimo'] ?></td>
                            <td>
                                <?php if ($sinStock): ?>
                                    <span class="badge-status badge-inactive">Sin stock</span>
                                <?php elseif ($critico): ?>
                                    <span class="badge-status" style="background:rgba(245,158,11,0.15);color:#f59e0b;">Stock crítico</span>
                                <?php else: ?>
                                    <span class="badge-status badge-active">Normal</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-info" onclick="verLotes(<?= $p['id'] ?>, '<?= addslashes($p['nombre']) ?>')">
                                    <i class="bi bi-eye"></i> Ver lotes
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 2: Lotes PEPS -->
    <div class="tab-pane fade" id="tabLotes">
        <div class="table-card">
            <div class="table-card-header">
                <span class="table-card-title">Historial de Lotes (PEPS)</span>
            </div>
            <?php if (empty($lotes)): ?>
                <div class="empty-state">
                    <i class="bi bi-archive"></i>
                    <p>No hay lotes registrados</p>
                </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad Inicial</th>
                            <th>Cantidad Disponible</th>
                            <th>Costo Unitario</th>
                            <th>Fecha Entrada</th>
                            <th>Referencia</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lotes as $l): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($l['producto_nombre'] ?? '-') ?></strong></td>
                            <td><?= $l['cantidad_inicial'] ?> uni</td>
                            <td><?= $l['cantidad_disponible'] ?> uni</td>
                            <td>Bs. <?= number_format($l['costo_unitario'], 2) ?></td>
                            <td><?= date('d/m/Y', strtotime($l['fecha_entrada'])) ?></td>
                            <td><?= htmlspecialchars($l['referencia'] ?? '-') ?></td>
                            <td>
                                <?php if ($l['activo'] && $l['cantidad_disponible'] > 0): ?>
                                    <span class="badge-status badge-active">Activo</span>
                                <?php else: ?>
                                    <span class="badge-status badge-inactive">Agotado</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- TAB 3: Registrar Entrada -->
    <div class="tab-pane fade" id="tabEntrada">
        <div class="table-card">
            <div class="table-card-header">
                <span class="table-card-title">Nueva Entrada de Inventario</span>
            </div>
            <div class="p-4">
                <form method="POST">
                    <input type="hidden" name="action" value="add_lote">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Producto *</label>
                            <select name="producto_id" class="form-select" required>
                                <option value="">Seleccionar producto</option>
                                <?php foreach ($productos as $p): ?>
                                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Cantidad (unidades) *</label>
                            <input type="number" name="cantidad" class="form-control" required min="1">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Costo Unitario (Bs.) *</label>
                            <input type="number" name="costo_unitario" class="form-control" required step="0.01" min="0.01">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Referencia / Factura</label>
                            <input type="text" name="referencia" class="form-control" placeholder="Factura #, Proveedor, etc.">
                        </div>
                    </div>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> El lote se registrará con la fecha actual y se aplicará el método PEPS para futuras ventas.
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Registrar Entrada
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Lotes Producto -->
<div class="modal fade" id="modalLotesProducto" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLotesTitle">Lotes del producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalLotesBody">
                <div class="text-center py-4"><div class="spinner-border"></div></div>
            </div>
        </div>
    </div>
</div>

<script>
function verLotes(id, nombre) {
    document.getElementById('modalLotesTitle').textContent = 'Lotes de: ' + nombre;
    document.getElementById('modalLotesBody').innerHTML = '<div class="text-center py-4"><div class="spinner-border"></div></div>';
    new bootstrap.Modal(document.getElementById('modalLotesProducto')).show();
    
    fetch(BASE_URL + '/admin/inventario.php?action=get_lotes&id=' + id)
        .then(function(response) {
            if (!response.ok) {
                throw new Error('Error HTTP: ' + response.status);
            }
            return response.json();
        })
        .then(function(data) {
            if (!data || data.length === 0) {
                document.getElementById('modalLotesBody').innerHTML = '<div class="text-center py-4 text-muted"><i class="bi bi-archive fs-1"></i><p>No hay lotes registrados para este producto</p></div>';
                return;
            }
            
            let html = `
                <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Cantidad Inicial</th>
                            <th>Disponible</th>
                            <th>Costo Unitario</th>
                            <th>Fecha Entrada</th>
                            <th>Referencia</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${data.map(function(l) {
                            return `
                                <tr>
                                    <td>${l.cantidad_inicial || 0} uni</td>
                                    <td>${l.cantidad_disponible || 0} uni</td>
                                    <td>Bs. ${parseFloat(l.costo_unitario || 0).toFixed(2)}</td>
                                    <td>${l.fecha_entrada ? new Date(l.fecha_entrada).toLocaleDateString() : '-'}</td>
                                    <td>${l.referencia || '-'}</td>
                                    <td>${(l.activo && l.cantidad_disponible > 0) ? '<span class="badge-status badge-active">Activo</span>' : '<span class="badge-status badge-inactive">Agotado</span>'}</td>
                                </tr>
                            `;
                        }).join('')}
                    </tbody>
                </table>
                </div>
            `;
            document.getElementById('modalLotesBody').innerHTML = html;
        })
        .catch(function(err) {
            document.getElementById('modalLotesBody').innerHTML = '<div class="alert alert-danger">Error al cargar lotes: ' + err.message + '</div>';
        });
}

// Búsqueda en tabla de stock
document.getElementById('buscarStock')?.addEventListener('input', function(e) {
    let term = e.target.value.toLowerCase();
    let rows = document.querySelectorAll('#tablaStock tr');
    rows.forEach(function(row) {
        let nombre = row.cells[0]?.innerText.toLowerCase() || '';
        row.style.display = nombre.includes(term) ? '' : 'none';
    });
});
</script>

<?php include __DIR__ . '/../views/partials/footer_admin.php'; ?>